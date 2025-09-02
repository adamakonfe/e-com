<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des classes nécessaires pour le modèle Cart
use Illuminate\Database\Eloquent\Model; // Classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de retour pour les relations many-to-one
use App\Models\User; // Modèle utilisateur pour la relation
use App\Models\Product; // Modèle produit pour la relation

// Définition de la classe Cart qui représente le panier d'achat d'un utilisateur
class Cart extends Model
{
    // Attributs qui peuvent être assignés en masse (protection contre l'injection)
    protected $fillable = [
        'user_id',    // ID de l'utilisateur propriétaire du panier
        'product_id', // ID du produit ajouté au panier
        'quantity',   // Quantité de ce produit dans le panier
        'size',       // Taille sélectionnée pour ce produit
        'color'       // Couleur sélectionnée pour ce produit
    ];

    // Relation many-to-one : Un article de panier appartient à un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // Retourne l'utilisateur propriétaire de cet article
    }

    // Relation many-to-one : Un article de panier fait référence à un produit
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class); // Retourne le produit associé à cet article
    }
} // Fin de la classe Cart
