<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des helpers
namespace App\Helpers;

// Importation de la classe utilitaire pour les chaînes de caractères
use Illuminate\Support\Str; // Utilitaires pour manipuler les chaînes

// Définition de la classe SeoHelper qui fournit des outils pour l'optimisation SEO
class SeoHelper
{
    // Méthode statique pour générer un titre SEO optimisé
    public static function generateTitle($title, $suffix = null)
    {
        $appName = config('app.name'); // Récupération du nom de l'application depuis la configuration
        $suffix = $suffix ?: $appName; // Utilise le suffixe fourni ou le nom de l'app par défaut
        return $title . ' | ' . $suffix; // Retourne le titre formaté avec séparateur
    } // Fin de la méthode generateTitle

    // Méthode statique pour générer une meta description optimisée
    public static function generateDescription($content, $limit = 160)
    {
        return Str::limit(strip_tags($content), $limit); // Supprime les balises HTML et limite à 160 caractères
    } // Fin de la méthode generateDescription

    // Méthode statique pour générer des mots-clés SEO basés sur un produit
    public static function generateKeywords($product)
    {
        return implode(', ', [ // Joint les éléments avec des virgules
            $product->name, // Nom du produit
            $product->brand, // Marque du produit
            $product->category, // Catégorie du produit
            'boutique en ligne', // Mot-clé générique
            'achat', // Mot-clé d'action
            'vente' // Mot-clé commercial
        ]); // Retourne la chaîne de mots-clés
    } // Fin de la méthode generateKeywords

    // Méthode statique pour générer des données structurées JSON-LD pour le SEO
    public static function generateStructuredData($product)
    {
        return [ // Tableau associatif pour les données structurées
            '@context' => 'https://schema.org/', // Contexte Schema.org
            '@type' => 'Product', // Type d'objet : Produit
            'name' => $product->name, // Nom du produit
            'description' => self::generateDescription($product->description), // Description optimisée
            'brand' => ['@type' => 'Brand', 'name' => $product->brand], // Informations de marque
            'offers' => [ // Informations sur l'offre commerciale
                '@type' => 'Offer', // Type d'objet : Offre
                'price' => $product->price, // Prix du produit
                'priceCurrency' => 'EUR', // Devise (Euro)
                'availability' => $product->stock > 0 ? 'InStock' : 'OutOfStock' // Disponibilité basée sur le stock
            ] // Fin des informations d'offre
        ]; // Retourne le tableau de données structurées
    } // Fin de la méthode generateStructuredData
} // Fin de la classe SeoHelper