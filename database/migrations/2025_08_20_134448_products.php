<?php // Ouverture de la balise PHP

// Importation des classes nécessaires pour les migrations Laravel
use Illuminate\Database\Migrations\Migration; // Classe de base pour les migrations
use Illuminate\Database\Schema\Blueprint; // Classe pour définir la structure des tables
use Illuminate\Support\Facades\Schema; // Facade pour manipuler le schéma de base de données

// Retourne une classe anonyme qui étend Migration
return new class extends Migration
{
    /**
     * Run the migrations.
     * Exécute la migration - crée la table products
     */
    public function up(): void // Méthode d'application de la migration
    {
        // Création de la table 'products' pour stocker les produits de l'e-boutique
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Clé primaire auto-incrémentée (bigint unsigned)
            $table->string('name'); // Nom du produit (varchar 255)
            $table->text('description'); // Description détaillée du produit (text)
            $table->decimal('price', 8, 2); // Prix du produit (8 chiffres, 2 décimales)
            $table->decimal('compare_price', 8, 2)->nullable(); // Prix barré pour les promotions (nullable)
            $table->string('brand'); // Marque du produit (varchar 255)
            $table->string('category'); // Catégorie du produit (varchar 255) - ou foreignId si table categories
            $table->integer('stock'); // Quantité en stock (integer)
            $table->string('size')->nullable(); // Taille du produit (nullable, varchar 255)
            $table->string('color')->nullable(); // Couleur du produit (nullable, varchar 255)
            $table->string('image')->nullable(); // Chemin vers l'image du produit (nullable, varchar 255)
            $table->timestamps(); // Colonnes created_at et updated_at automatiques
        });
    }

    /**
     * Reverse the migrations.
     * Annule la migration - supprime la table products
     */
    public function down(): void // Méthode de rollback de la migration
    {
        Schema::dropIfExists('products'); // Supprime la table products si elle existe
    }
}; // Fin de la classe anonyme de migration
