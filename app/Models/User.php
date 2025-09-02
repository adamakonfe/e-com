<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation des traits et classes nécessaires pour le modèle User
// use Illuminate\Contracts\Auth\MustVerifyEmail; // Interface pour la vérification d'email (commentée)
use Illuminate\Database\Eloquent\Factories\HasFactory; // Trait pour les factories de test
use Illuminate\Database\Eloquent\Relations\HasMany; // Type de retour pour les relations one-to-many
use Illuminate\Foundation\Auth\User as Authenticatable; // Classe de base pour l'authentification
use Illuminate\Notifications\Notifiable; // Trait pour l'envoi de notifications
use Laravel\Sanctum\HasApiTokens; // Trait pour la gestion des tokens API
use App\Models\Cart; // Modèle du panier d'achat
use App\Models\Order; // Modèle des commandes
use App\Models\Review; // Modèle des avis produits
use App\Models\Wishlist; // Modèle de la liste de souhaits

// Définition de la classe User qui hérite d'Authenticatable pour l'authentification
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */ // Annotation PHPDoc pour le trait Factory
    use HasApiTokens, HasFactory, Notifiable; // Utilisation des traits pour les tokens API, factories et notifications

    /**
     * Les attributs qui peuvent être assignés en masse (mass assignment).
     * Sécurise les champs modifiables via les formulaires
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',        // Nom complet de l'utilisateur
        'email',       // Adresse email unique
        'password',    // Mot de passe hashé
        'phone',       // Numéro de téléphone
        'address',     // Adresse de livraison
        'city',        // Ville de résidence
        'postal_code', // Code postal
        'country',     // Pays de résidence
    ];

    /**
     * Les attributs qui doivent être cachés lors de la sérialisation.
     * Protège les données sensibles dans les réponses JSON/API
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',      // Mot de passe (ne doit jamais être exposé)
        'remember_token', // Token de session "Se souvenir de moi"
    ];

    /**
     * Définit les types de casting pour les attributs.
     * Convertit automatiquement les types de données
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Convertit en objet Carbon DateTime
            'password' => 'hashed',            // Hash automatiquement le mot de passe
        ];
    }

    // Relation one-to-many : Un utilisateur peut avoir plusieurs articles dans son panier
    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class); // Retourne tous les articles du panier de cet utilisateur
    }

    // Relation one-to-many : Un utilisateur peut avoir plusieurs commandes
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class); // Retourne toutes les commandes de cet utilisateur
    }

    // Relation one-to-many : Un utilisateur peut avoir plusieurs avis
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class); // Retourne tous les avis rédigés par cet utilisateur
    }

    // Accesseur pour calculer le montant total du panier
    public function getCartTotalAttribute()
    {
        return $this->cartItems->sum(function ($item) { // Parcourt tous les articles du panier
            return $item->quantity * $item->product->price; // Calcule : quantité × prix unitaire
        }); // Retourne la somme totale du panier
    }

    // Accesseur pour calculer le nombre total d'articles dans le panier
    public function getCartCountAttribute()
    {
        return $this->cartItems->sum('quantity'); // Additionne toutes les quantités des articles
    }

    // Relation one-to-many : Un utilisateur peut avoir plusieurs articles en liste de souhaits
    public function wishlist(): HasMany
    {
        return $this->hasMany(Wishlist::class); // Retourne tous les articles de la wishlist
    }

    // Méthode pour vérifier si un produit est dans la liste de souhaits
    public function hasInWishlist($productId)
    {
        return $this->wishlist()->where('product_id', $productId)->exists(); // Vérifie l'existence du produit dans la wishlist
    }
} // Fin de la classe User
