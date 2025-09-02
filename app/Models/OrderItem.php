<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des classes nécessaires pour le modèle OrderItem
use Illuminate\Database\Eloquent\Model; // Classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de retour pour les relations many-to-one
use App\Models\Order; // Modèle de commande pour la relation
use App\Models\Product; // Modèle de produit pour la relation

// Définition de la classe OrderItem qui représente un article dans une commande
class OrderItem extends Model
{
    // Attributs qui peuvent être assignés en masse (protection contre l'injection)
    protected $fillable = [
        'order_id',   // ID de la commande à laquelle appartient cet article
        'product_id', // ID du produit commandé
        'quantity',   // Quantité commandée de ce produit
        'price',      // Prix unitaire au moment de la commande (historique)
        'size',       // Taille sélectionnée pour ce produit
        'color'       // Couleur sélectionnée pour ce produit
    ];

    // Relation many-to-one : Un article appartient à une commande
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class); // Retourne la commande parent de cet article
    }

    // Relation many-to-one : Un article fait référence à un produit
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class); // Retourne le produit associé à cet article
    }
} // Fin de la classe OrderItem
