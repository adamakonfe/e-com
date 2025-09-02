<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Home
use App\Models\Product; // Modèle Product pour récupérer les produits
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Cache; // Facade pour la gestion du cache

// Définition de la classe HomeController qui gère la page d'accueil
class HomeController extends Controller
{
    // Méthode pour afficher la page d'accueil
    public function index()
    {
        // Récupération des produits mis en avant avec cache de 1 heure (3600 secondes)
        $featuredProducts = Cache::remember('featured_products', 3600, function () {
            return Product::select('id', 'name', 'price', 'image', 'brand') // Sélection des champs nécessaires
                ->where('stock', '>', 0) // Filtre uniquement les produits en stock
                ->inRandomOrder() // Ordre aléatoire pour varier l'affichage
                ->take(8) // Limite à 8 produits
                ->get(); // Exécution de la requête
        }); // Fin du cache des produits mis en avant
        
        // Récupération des nouveautés avec cache de 30 minutes (1800 secondes)
        $newArrivals = Cache::remember('new_arrivals', 1800, function () {
            return Product::select('id', 'name', 'price', 'image', 'brand') // Sélection des champs nécessaires
                ->where('stock', '>', 0) // Filtre uniquement les produits en stock
                ->latest() // Tri par date de création décroissante
                ->take(8) // Limite à 8 produits
                ->get(); // Exécution de la requête
        }); // Fin du cache des nouveautés
        
        // Retour de la vue avec les données des produits
        return view('home', compact('featuredProducts', 'newArrivals'));
    } // Fin de la méthode index
} // Fin de la classe HomeController
