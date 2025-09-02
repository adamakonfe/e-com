<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Product
use App\Models\Product; // Modèle Product pour les opérations CRUD
use App\Services\CacheService; // Service de cache personnalisé
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Storage; // Facade pour la gestion des fichiers
use Illuminate\Support\Str; // Utilitaires pour les chaînes de caractères

// Définition de la classe ProductController qui gère les produits
class ProductController extends Controller
{
    /**
     * Méthode pour afficher la liste des produits avec filtrage et tri
     */
    public function index(Request $request)
        {
        // Construction de la requête de base avec les relations nécessaires
        $query = Product::query()
            ->withAvg('reviews', 'rating') // Calcule la moyenne des notes des avis
            ->withCount('reviews'); // Compte le nombre d'avis

        // Filtrage par catégorie si spécifiée dans la requête
        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category); // Applique le filtre de catégorie
        }

        // Recherche par terme dans nom, description ou marque
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search; // Récupère le terme de recherche
            $query->where(function($q) use ($search) { // Groupe les conditions OR
                $q->where('name', 'like', "%{$search}%") // Recherche dans le nom
                  ->orWhere('description', 'like', "%{$search}%") // Recherche dans la description
                  ->orWhere('brand', 'like', "%{$search}%"); // Recherche dans la marque
            }); // Fin du groupe de conditions de recherche
        }

        // Filtrage par prix minimum si spécifié
        if ($request->has('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price); // Applique le filtre prix minimum
        }
        
        // Filtrage par prix maximum si spécifié
        if ($request->has('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price); // Applique le filtre prix maximum
        }
// Tri des produits selon le paramètre de tri
switch ($request->sort) {
    case 'price_asc': // Tri par prix croissant
        $query->orderBy('price', 'asc');
        break;
    case 'price_desc': // Tri par prix décroissant
        $query->orderBy('price', 'desc');
        break;
    case 'newest': // Tri par date de création décroissante
        $query->latest();
        break;
    case 'rating_desc': // Tri par note moyenne décroissante
        $query->withAvg('reviews', 'rating')
              ->orderBy('reviews_avg_rating', 'desc');
        break;
    case 'name_asc': // Tri alphabétique croissant
        $query->orderBy('name', 'asc');
        break;
    case 'name_desc': // Tri alphabétique décroissant
        $query->orderBy('name', 'desc');
        break;
    default: // Tri par défaut (plus récents)
        $query->latest();
    } // Fin du switch de tri
        // Récupération des produits avec pagination (12 par page)
        $products = $query->paginate(12)->withQueryString();
        
        // Récupération des catégories depuis le cache
        $categories = CacheService::categories();

        // Récupération de la fourchette de prix depuis le cache
        $priceRange = CacheService::priceRange();
        $minPrice = $request->has('min_price') ? $request->min_price : $priceRange['min']; // Prix min actuel ou global
        $maxPrice = $request->has('max_price') ? $request->max_price : $priceRange['max']; // Prix max actuel ou global

        // Retour de la vue avec toutes les données nécessaires
        return view('products.index', [
            'products' => $products, // Liste paginée des produits
            'categories' => $categories, // Liste des catégories
            'minPrice' => $minPrice, // Prix minimum pour le filtre
            'maxPrice' => $maxPrice, // Prix maximum pour le filtre
            'metaTitle' => 'Boutique en ligne - ' . config('app.name'), // Titre SEO
            'metaDescription' => 'Découvrez notre sélection de produits de qualité à des prix compétitifs.' // Description SEO
        ]);
    } // Fin de la méthode index

    /**
     * Méthode pour afficher un produit spécifique
     */
    public function show(Product $product)
    {
        // Chargement des avis approuvés avec l'utilisateur
        $product->load(['reviews' => function($query) {
            $query->where('status', 'approved'); // Filtre uniquement les avis approuvés
        }]);

        // Récupération des avis paginés avec les informations utilisateur
        $reviews = $product->reviews()
            ->with('user:id,name') // Charge uniquement l'ID et le nom de l'utilisateur
            ->where('status', 'approved') // Filtre les avis approuvés
            ->orderBy('created_at', 'desc') // Tri par date décroissante
            ->paginate(5); // Pagination de 5 avis par page

        // Initialisation des variables pour la gestion des avis utilisateur
        $userHasReviewed = false; // L'utilisateur a-t-il déjà laissé un avis ?
        $userReview = null; // Avis de l'utilisateur actuel
        $canReview = true; // L'utilisateur peut-il laisser un avis ? (par défaut oui)
        
        // Vérification si l'utilisateur est connecté
        if (auth()->check()) {
            // Recherche d'un avis existant de cet utilisateur pour ce produit
            $userReview = $product->reviews()
                ->where('user_id', auth()->id()) // Filtre par ID utilisateur
                ->first(); // Récupère le premier (et unique) avis
                
            $userHasReviewed = (bool) $userReview; // Conversion en booléen
            
            // Logique commentée pour restreindre les avis aux acheteurs uniquement
            // Vous pouvez décommenter pour activer cette fonctionnalité
            // $hasOrdered = Order::where('user_id', auth()->id())
            //     ->whereHas('items', function($query) use ($product) {
            //         $query->where('product_id', $product->id);
            //     })
            //     ->where('status', 'delivered')
            //     ->exists();
            // $canReview = $hasOrdered;
        }

        // Récupération des produits similaires (même catégorie)
        $relatedProducts = Product::where('category', $product->category) // Même catégorie
            ->where('id', '!=', $product->id) // Exclut le produit actuel
            ->inRandomOrder() // Ordre aléatoire
            ->take(4) // Limite à 4 produits
            ->get(); // Exécution de la requête

        // Génération des métadonnées SEO
        $metaTitle = $product->name . ' | ' . config('app.name'); // Titre avec nom du produit
        $metaDescription = Str::limit(strip_tags($product->description), 160); // Description limitée à 160 caractères

        // Retour de la vue avec toutes les données du produit
        return view('products.show', [
            'product' => $product, // Produit principal
            'relatedProducts' => $relatedProducts, // Produits similaires
            'reviews' => $reviews, // Avis paginés
            'userHasReviewed' => $userHasReviewed, // Booléen avis utilisateur
            'userReview' => $userReview, // Avis de l'utilisateur actuel
            'canReview' => $canReview, // Permission de laisser un avis
            'metaTitle' => $metaTitle, // Titre SEO
            'metaDescription' => $metaDescription, // Description SEO
        ]);
    } // Fin de la méthode show

    // Les méthodes suivantes nécessitent une authentification et des autorisations admin
    
    // Méthode pour afficher le formulaire de création d'un produit
    public function create()
    {
        return view('products.create'); // Retourne la vue de création
    }

    // Méthode pour enregistrer un nouveau produit
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validated = $request->validate([
            'name' => 'required|string|max:255', // Nom obligatoire, chaîne, max 255 caractères
            'description' => 'required|string', // Description obligatoire
            'price' => 'required|numeric|min:0', // Prix obligatoire, numérique, positif
            'brand' => 'required|string|max:255', // Marque obligatoire
            'category' => 'required|string|max:255', // Catégorie obligatoire
            'stock' => 'required|integer|min:0', // Stock obligatoire, entier positif
            'size' => 'nullable|string', // Taille optionnelle
            'color' => 'nullable|string', // Couleur optionnelle
            'image' => 'nullable|image|max:2048', // Image optionnelle, max 2MB
        ]);

        // Gestion de l'upload d'image si présente
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public'); // Stockage dans public/products
        }

        // Création du produit en base de données
        Product::create($validated);

        // Redirection avec message de succès
        return redirect()->route('products.index')
            ->with('success', 'Produit créé avec succès.');
    } // Fin de la méthode store

    // Méthode pour afficher le formulaire d'édition d'un produit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product')); // Retourne la vue d'édition avec le produit
    }

    // Méthode pour mettre à jour un produit existant
    public function update(Request $request, Product $product)
    {
        // Validation des données du formulaire (identique à store)
        $validated = $request->validate([
            'name' => 'required|string|max:255', // Nom obligatoire
            'description' => 'required|string', // Description obligatoire
            'price' => 'required|numeric|min:0', // Prix obligatoire et positif
            'brand' => 'required|string|max:255', // Marque obligatoire
            'category' => 'required|string|max:255', // Catégorie obligatoire
            'stock' => 'required|integer|min:0', // Stock obligatoire et positif
            'size' => 'nullable|string', // Taille optionnelle
            'color' => 'nullable|string', // Couleur optionnelle
            'image' => 'nullable|image|max:2048', // Nouvelle image optionnelle
        ]);

        // Gestion du remplacement d'image
        if ($request->hasFile('image')) {
            // Suppression de l'ancienne image si elle existe
            if ($product->image) {
                Storage::disk('public')->delete($product->image); // Supprime l'ancien fichier
            }
            $validated['image'] = $request->file('image')->store('products', 'public'); // Stocke la nouvelle image
        }

        // Mise à jour du produit en base de données
        $product->update($validated);

        // Redirection avec message de succès
        return redirect()->route('products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    } // Fin de la méthode update

    // Méthode pour supprimer un produit
    public function destroy(Product $product)
    {
        // Suppression de l'image associée si elle existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image); // Supprime le fichier image
        }
        
        // Suppression du produit de la base de données
        $product->delete();

        // Redirection avec message de succès
        return redirect()->route('products.index')
            ->with('success', 'Produit supprimé avec succès.');
    } // Fin de la méthode destroy
} // Fin de la classe ProductController
