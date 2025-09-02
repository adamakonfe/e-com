<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Wishlist
use App\Models\Wishlist; // Modèle Wishlist pour les opérations CRUD de la liste de souhaits
use App\Models\Product; // Modèle Product pour les informations produit
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP

// Définition de la classe WishlistController qui gère la liste de souhaits
class WishlistController extends Controller
{
    // Méthode pour afficher la liste de souhaits de l'utilisateur
    public function index()
    {
        // Récupération des articles de la wishlist avec les informations produit
        $wishlistItems = auth()->user()->wishlist()->with('product')->get();
        return view('wishlist.index', compact('wishlistItems')); // Retour de la vue wishlist
    } // Fin de la méthode index

    // Méthode pour ajouter un produit à la liste de souhaits
    public function store(Product $product)
    {
        // Vérification si le produit existe déjà dans la wishlist de l'utilisateur
        $exists = Wishlist::where('user_id', auth()->id()) // Filtre par utilisateur connecté
                         ->where('product_id', $product->id) // Filtre par produit
                         ->exists(); // Vérifie l'existence

        // Si le produit n'est pas déjà dans la wishlist
        if (!$exists) {
            // Création d'un nouvel élément dans la wishlist
            Wishlist::create([
                'user_id' => auth()->id(), // ID de l'utilisateur connecté
                'product_id' => $product->id // ID du produit à ajouter
            ]);
        }

        // Redirection avec message de succès
        return back()->with('success', 'Produit ajouté à la wishlist');
    } // Fin de la méthode store

    // Méthode pour retirer un produit de la liste de souhaits
    public function destroy(Product $product)
    {
        // Suppression du produit de la wishlist de l'utilisateur
        Wishlist::where('user_id', auth()->id()) // Filtre par utilisateur connecté
               ->where('product_id', $product->id) // Filtre par produit
               ->delete(); // Suppression de l'enregistrement

        // Redirection avec message de succès
        return back()->with('success', 'Produit retiré de la wishlist');
    } // Fin de la méthode destroy
} // Fin de la classe WishlistController