<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes du modèle
namespace App\Models;

// Importation de la classe de base pour les modèles Eloquent
use Illuminate\Database\Eloquent\Model; // Classe de base pour tous les modèles de données

// Définition de la classe Wishlist qui représente la liste de souhaits des utilisateurs
class Wishlist extends Model
{
    // Attributs qui peuvent être assignés en masse (protection contre l'injection)
    protected $fillable = ['user_id', 'product_id']; // ID utilisateur et ID produit

    // Relation many-to-one : Un élément de wishlist appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class); // Retourne l'utilisateur propriétaire de cette wishlist
    }

    // Relation many-to-one : Un élément de wishlist fait référence à un produit
    public function product()
    {
        return $this->belongsTo(Product::class); // Retourne le produit ajouté à la wishlist
    }
} // Fin de la classe Wishlist