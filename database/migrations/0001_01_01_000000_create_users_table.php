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
     * Exécute les migrations - crée les tables nécessaires
     */
    public function up(): void // Méthode d'application de la migration
    {
        // Création de la table 'users' pour stocker les utilisateurs
        Schema::create('users', function (Blueprint $table) {
            // Clé primaire auto-incrémentée (bigint unsigned)
            $table->id(); 
            // Nom de l'utilisateur (varchar 255)
            $table->string('name'); 
            // Email unique avec longueur limitée pour compatibilité MySQL
            $table->string('email', 191)->unique(); 
            // Date de vérification de l'email (nullable)
            $table->timestamp('email_verified_at')->nullable(); 
            // Mot de passe haché (varchar 255)
            $table->string('password'); 
            // Token "Se souvenir de moi" pour l'authentification persistante
            $table->rememberToken(); 
            // Colonnes created_at et updated_at automatiques
            $table->timestamps(); 
        });

        // Création de la table 'password_reset_tokens' pour les réinitialisations de mot de passe
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // Email comme clé primaire
            $table->string('email')->primary(); 
            // Token de réinitialisation généré
            $table->string('token'); 
            // Date de création du token
            $table->timestamp('created_at')->nullable(); 
        });

        // Création de la table 'sessions' pour stocker les sessions utilisateur
        Schema::create('sessions', function (Blueprint $table) {
            // ID de session comme clé primaire
            $table->string('id')->primary(); 
            // ID utilisateur (nullable pour invités) avec index
            $table->foreignId('user_id')->nullable()->index(); 
            // Adresse IP (45 chars pour IPv6)
            $table->string('ip_address', 45)->nullable(); 
            // User agent du navigateur
            $table->text('user_agent')->nullable(); 
            // Données de session sérialisées
            $table->longText('payload'); 
            // Timestamp de dernière activité avec index
            $table->integer('last_activity')->index(); 
        });
    }

    /**
     * Reverse the migrations.
     * Annule les migrations - supprime les tables créées
     */
    public function down(): void // Méthode de rollback de la migration
    {
        // Supprime la table users si elle existe
        Schema::dropIfExists('users'); 
        // Supprime la table password_reset_tokens si elle existe
        Schema::dropIfExists('password_reset_tokens'); 
        // Supprime la table sessions si elle existe
        Schema::dropIfExists('sessions'); 
    }
}; // Fin de la classe anonyme de migration
