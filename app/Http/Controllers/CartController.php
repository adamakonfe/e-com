<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Cart
use App\Models\Cart; // Modèle Cart pour les opérations CRUD du panier
use App\Models\Product; // Modèle Product pour les informations produit
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Auth; // Facade pour l'authentification
use Illuminate\Support\Facades\Cache; // Facade pour la gestion du cache

// Définition de la classe CartController qui gère le panier d'achat
class CartController extends Controller
{
    // Méthode pour afficher le contenu du panier
    public function index()
    {
        // Récupération des articles du panier de l'utilisateur connecté avec les infos produit
        $cartItems = Auth::user()->cartItems()
            ->with('product:id,name,price,image,brand,stock') // Charge uniquement les champs nécessaires du produit
            ->get(); // Exécute la requête
        
        // Calcul du montant total du panier
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price; // Quantité × prix unitaire pour chaque article
        }); // Somme de tous les articles

        // Retour de la vue panier avec les données
        return view('cart.index', compact('cartItems', 'total'));
    } // Fin de la méthode index

    // Méthode pour ajouter un produit au panier
    public function store(Request $request, Product $product)
    {
        // Validation des données du formulaire d'ajout
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock, // Quantité obligatoire, entre 1 et stock disponible
            'selectedSize' => 'nullable|string', // Taille optionnelle
            'selectedColor' => 'nullable|string', // Couleur optionnelle
        ]);

        // Vérification si le produit existe déjà dans le panier avec les mêmes caractéristiques
        $existingCartItem = Auth::user()->cartItems()
            ->where('product_id', $product->id) // Même produit
            ->where('size', $request->selectedSize) // Même taille
            ->where('color', $request->selectedColor) // Même couleur
            ->first(); // Récupère le premier résultat

        // Si l'article existe déjà, mise à jour de la quantité
        if ($existingCartItem) {
            $newQuantity = $existingCartItem->quantity + $request->quantity; // Nouvelle quantité totale
            if ($newQuantity > $product->stock) { // Vérification du stock disponible
                return back()->with('error', 'Stock insuffisant'); // Message d'erreur si dépassement
            }
            $existingCartItem->update(['quantity' => $newQuantity]); // Mise à jour de la quantité
        } else {
            // Création d'un nouvel article dans le panier
            Auth::user()->cartItems()->create([
                'product_id' => $product->id, // ID du produit
                'quantity' => $request->quantity, // Quantité demandée
                'size' => $request->selectedSize, // Taille sélectionnée
                'color' => $request->selectedColor, // Couleur sélectionnée
            ]);
        }

        // Suppression du cache du compteur de panier pour forcer la mise à jour
        Cache::forget('cart_count_' . Auth::id());
        
        // Redirection avec message de succès
        return back()->with('success', 'Produit ajouté au panier');
    } // Fin de la méthode store

    // Méthode pour mettre à jour la quantité d'un article du panier
    public function update(Request $request, Cart $cart)
    {
        // Validation de la nouvelle quantité
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->stock, // Entre 1 et stock disponible
        ]);

        // Mise à jour de la quantité de l'article
        $cart->update([
            'quantity' => $request->quantity, // Nouvelle quantité
        ]);

        // Redirection vers le panier avec message de succès
        return redirect()->route('cart.index')
            ->with('success', 'Quantité mise à jour avec succès');
    } // Fin de la méthode update

    // Méthode pour supprimer un article du panier
    public function destroy(Cart $cart)
    {
        $this->authorize('delete', $cart); // Vérification des autorisations (policy)
        $cart->delete(); // Suppression de l'article
        
        // Suppression du cache du compteur de panier
        Cache::forget('cart_count_' . Auth::id());

        // Redirection vers le panier avec message de succès
        return redirect()->route('cart.index')
            ->with('success', 'Produit retiré du panier');
    } // Fin de la méthode destroy

    // Méthode pour afficher la page de commande (checkout)
    public function checkout()
    {
        // Récupération des articles du panier avec les informations produit
        $cartItems = Auth::user()->cartItems()->with('product')->get();
        
        // Vérification si le panier est vide
        if ($cartItems->isEmpty()) {
            return redirect()->route('products.index') // Redirection vers la boutique
                ->with('error', 'Votre panier est vide'); // Message d'erreur
        }

        // Calcul du montant total de la commande
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price; // Quantité × prix pour chaque article
        }); // Somme totale

        // Retour de la vue checkout avec les données
        return view('cart.checkout', compact('cartItems', 'total'));
    } // Fin de la méthode checkout
} // Fin de la classe CartController
