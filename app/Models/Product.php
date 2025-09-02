<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des classes nécessaires pour le modèle Product
use Illuminate\Database\Eloquent\Model; // Classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Relations\HasMany; // Type de retour pour les relations one-to-many
use App\Models\Cart; // Modèle du panier pour la relation
use App\Models\OrderItem; // Modèle des articles de commande pour la relation
use App\Models\Review; // Modèle des avis pour la relation

// Définition de la classe Product qui représente les produits de l'e-boutique
class Product extends Model
{
    // Attributs qui peuvent être assignés en masse (protection contre l'injection)
    protected $fillable = [
        'name',         // Nom du produit
        'description',  // Description détaillée du produit
        'price',        // Prix de vente actuel
        'brand',        // Marque du produit
        'category',     // Catégorie du produit
        'image',        // URL ou chemin de l'image principale
        'stock',        // Quantité en stock
        'size',         // Tailles disponibles
        'color',        // Couleurs disponibles
        'compare_price' // Prix de comparaison (prix barré)
    ];

    // Relation one-to-many : Un produit peut être dans plusieurs paniers
    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class); // Retourne tous les articles de panier contenant ce produit
    }

    // Relation one-to-many : Un produit peut être dans plusieurs commandes
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class); // Retourne tous les articles de commande de ce produit
    }

    /**
     * Relation one-to-many : Un produit peut avoir plusieurs avis
     */
    public function reviews()
    {
        return $this->hasMany(Review::class); // Retourne tous les avis de ce produit
    }

    /**
     * Accesseur pour calculer la note moyenne du produit
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating'); // Calcule la moyenne des notes des avis
    }

    /**
     * Accesseur pour compter le nombre d'avis du produit
     */
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count(); // Compte le nombre total d'avis
    }

    /**
     * Méthode pour vérifier si le produit a des avis
     */
    public function hasReviews()
    {
        return $this->reviews_count > 0; // Retourne true si le produit a au moins un avis
    }

    /**
     * Accesseur pour obtenir le statut du stock en français
     */
    public function getStockStatusAttribute()
    {
        if ($this->stock > 10) { // Si plus de 10 articles en stock
            return 'En stock'; // Statut normal
        } elseif ($this->stock > 0) { // Si entre 1 et 10 articles
            return 'Plus que ' . $this->stock . ' disponible(s)'; // Alerte stock faible
        }
        return 'Rupture de stock'; // Aucun stock disponible
    }

    /**
     * Méthode pour vérifier si le produit est en stock
     */
    public function isInStock()
    {
        return $this->stock > 0; // Retourne true si au moins 1 article en stock
    }

    /**
     * Accesseur pour formater le prix avec la devise
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 2, ',', ' ') . ' €'; // Format français avec espaces et virgule
    }

    /**
     * Accesseur pour calculer le pourcentage de réduction
     */
    public function getDiscountPercentageAttribute()
    {
        if ($this->compare_price && $this->compare_price > $this->price) { // Si prix de comparaison existe et supérieur
            return round((1 - $this->price / $this->compare_price) * 100); // Calcule le pourcentage de réduction
        }
        return null; // Aucune réduction
    }
} // Fin de la classe Product
