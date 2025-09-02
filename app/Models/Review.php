<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des classes nécessaires pour le modèle Review
use Illuminate\Database\Eloquent\Model; // Classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de retour pour les relations many-to-one

// Définition de la classe Review qui représente les avis clients sur les produits
class Review extends Model
{
    /**
     * Les attributs qui peuvent être assignés en masse (protection contre l'injection)
     *
     * @var array
     */
    protected $fillable = [
        'user_id',    // ID de l'utilisateur qui a rédigé l'avis
        'product_id', // ID du produit concerné par l'avis
        'rating',     // Note donnée (1 à 5 étoiles)
        'comment',    // Commentaire textuel de l'avis
        'status',     // Statut de modération (pending, approved, rejected)
    ];

    /**
     * Les attributs qui doivent être castés vers des types spécifiques
     *
     * @var array
     */
    protected $casts = [
        'rating' => 'integer',      // Cast la note en entier
        'created_at' => 'datetime', // Cast en objet Carbon DateTime
        'updated_at' => 'datetime', // Cast en objet Carbon DateTime
    ];

    /**
     * Relation many-to-one : Un avis appartient à un utilisateur
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // Retourne l'utilisateur auteur de l'avis
    }

    /**
     * Relation many-to-one : Un avis concerne un produit
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class); // Retourne le produit concerné par l'avis
    }

    /**
     * Scope pour filtrer uniquement les avis approuvés
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved'); // Filtre les avis avec statut 'approved'
    }

    /**
     * Méthode pour vérifier si l'avis est approuvé
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved'; // Retourne true si l'avis est approuvé
    }

    /**
     * Accesseur pour obtenir le libellé du statut en français
     */
    public function getStatusLabelAttribute(): string
    {
        return [ // Tableau de correspondance des statuts
            'pending' => 'En attente',   // Statut en attente de modération
            'approved' => 'Approuvé',    // Statut approuvé par un modérateur
            'rejected' => 'Rejeté',      // Statut rejeté par un modérateur
        ][$this->status] ?? $this->status; // Retourne le libellé ou le statut brut si non trouvé
    }

    /**
     * Accesseur pour générer l'affichage des étoiles en HTML
     */
    public function getRatingStarsAttribute(): string
    {
        $stars = ''; // Chaîne HTML pour les étoiles
        $fullStars = floor($this->rating); // Nombre d'étoiles pleines
        $hasHalfStar = $this->rating - $fullStars >= 0.5; // Vérifie s'il faut une demi-étoile
        
        // Ajoute les étoiles pleines
        $stars .= str_repeat('<i class="fas fa-star text-yellow-400"></i>', $fullStars);
        
        // Ajoute une demi-étoile si nécessaire
        if ($hasHalfStar) {
            $stars .= '<i class="fas fa-star-half-alt text-yellow-400"></i>'; // Icône demi-étoile
            $fullStars++; // Incrémente pour le calcul des étoiles vides
        }
        
        // Ajoute les étoiles vides pour compléter jusqu'à 5
        $emptyStars = 5 - $fullStars; // Calcule le nombre d'étoiles vides
        if ($emptyStars > 0) { // S'il reste des étoiles à afficher
            $stars .= str_repeat('<i class="far fa-star text-yellow-400"></i>', $emptyStars); // Icônes étoiles vides
        }
        
        return $stars; // Retourne la chaîne HTML complète
    }
} // Fin de la classe Review
