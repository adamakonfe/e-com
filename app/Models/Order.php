<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des classes nécessaires pour le modèle Order
use Illuminate\Database\Eloquent\Model; // Classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Type de retour pour les relations many-to-one
use Illuminate\Database\Eloquent\Relations\HasMany; // Type de retour pour les relations one-to-many
use App\Models\User; // Modèle utilisateur pour la relation
use App\Models\OrderItem; // Modèle des articles de commande
use App\Notifications\OrderStatusChanged; // Notification de changement de statut

// Définition de la classe Order qui hérite du modèle Eloquent
class Order extends Model
{
    // Attributs qui peuvent être assignés en masse (protection contre l'injection)
    protected $fillable = [
        'user_id',          // ID de l'utilisateur propriétaire de la commande
        'status',           // Statut de la commande (en_attente, confirmée, expédiée, livrée)
        'total',            // Montant total de la commande
        'shipping_address', // Adresse de livraison
        'billing_address',  // Adresse de facturation
        'payment_method',   // Méthode de paiement (carte, paypal, etc.)
        'payment_status',   // Statut du paiement (en_attente, payé, échoué)
        'tracking_number'   // Numéro de suivi de la livraison
    ];

    // Valeurs par défaut pour certains attributs lors de la création
    protected $attributes = [
        'status' => 'en_attente',         // Statut initial de la commande
        'payment_status' => 'en_attente'  // Statut initial du paiement
    ];

    // Relation many-to-one : Une commande appartient à un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // Retourne l'utilisateur propriétaire de cette commande
    }

    // Relation one-to-many : Une commande peut avoir plusieurs articles
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class); // Retourne tous les articles de cette commande
    }

    // Méthode appelée lors du démarrage du modèle (événements Eloquent)
    protected static function booted()
    {
        // Événement déclenché lors de la mise à jour d'une commande
        static::updated(function ($order) {
            // Vérifie si le statut de la commande a été modifié
            if ($order->isDirty('status')) {
                // Envoie une notification à l'utilisateur du changement de statut
                $order->user->notify(new OrderStatusChanged($order));
            }
        }); // Fin de l'événement updated
    } // Fin de la méthode booted
} // Fin de la classe Order
