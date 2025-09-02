<?php // Ouverture de la balise PHP

// Retourne un tableau de configuration pour l'application Laravel
return [

    /*
    |--------------------------------------------------------------------------
    | Application Name - Nom de l'application
    |--------------------------------------------------------------------------
    |
    | Cette valeur est le nom de votre application, qui sera utilisée quand le
    | framework a besoin de placer le nom de l'application dans une notification
    | ou d'autres éléments d'interface où le nom de l'application doit être affiché.
    |
    */

    'name' => env('APP_NAME', 'DamsoShop'), // Nom de l'application récupéré depuis .env, par défaut 'DamsoShop'

    /*
    |--------------------------------------------------------------------------
    | Application Environment - Environnement de l'application
    |--------------------------------------------------------------------------
    |
    | Cette valeur détermine "l'environnement" dans lequel votre application
    | s'exécute actuellement. Cela peut déterminer comment vous préférez configurer
    | divers services que l'application utilise. Définissez ceci dans votre fichier ".env".
    |
    */

    'env' => env('APP_ENV', 'production'), // Environnement de l'application (local, staging, production)

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode - Mode de débogage de l'application
    |--------------------------------------------------------------------------
    |
    | Quand votre application est en mode débogage, des messages d'erreur détaillés
    | avec des traces de pile seront affichés à chaque erreur qui se produit dans
    | votre application. Si désactivé, une page d'erreur générique simple est affichée.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false), // Mode débogage activé/désactivé, converti en booléen

    /*
    |--------------------------------------------------------------------------
    | Application URL - URL de l'application
    |--------------------------------------------------------------------------
    |
    | Cette URL est utilisée par la console pour générer correctement les URLs
    | lors de l'utilisation de l'outil de ligne de commande Artisan. Vous devriez
    | définir ceci à la racine de l'application pour qu'elle soit disponible dans les commandes Artisan.
    |
    */

    'url' => env('APP_URL', 'http://localhost'), // URL de base de l'application

    /*
    |--------------------------------------------------------------------------
    | Application Timezone - Fuseau horaire de l'application
    |--------------------------------------------------------------------------
    |
    | Ici vous pouvez spécifier le fuseau horaire par défaut pour votre application,
    | qui sera utilisé par les fonctions de date et date-heure PHP. Le fuseau horaire
    | est défini sur "UTC" par défaut car il convient à la plupart des cas d'usage.
    |
    */

    'timezone' => 'UTC', // Fuseau horaire par défaut de l'application

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration - Configuration des langues
    |--------------------------------------------------------------------------
    |
    | La locale de l'application détermine la locale par défaut qui sera utilisée
    | par les méthodes de traduction/localisation de Laravel. Cette option peut être
    | définie sur n'importe quelle locale pour laquelle vous prévoyez d'avoir des chaînes de traduction.
    |
    */

    'locale' => env('APP_LOCALE', 'en'), // Langue principale de l'application

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'), // Langue de secours si traduction manquante

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'), // Locale pour la génération de données factices

    /*
    |--------------------------------------------------------------------------
    | Encryption Key - Clé de chiffrement
    |--------------------------------------------------------------------------
    |
    | Cette clé est utilisée par les services de chiffrement de Laravel et devrait être
    | définie sur une chaîne aléatoire de 32 caractères pour s'assurer que toutes les valeurs
    | chiffrées sont sécurisées. Vous devriez faire ceci avant de déployer l'application.
    |
    */

    'cipher' => 'AES-256-CBC', // Algorithme de chiffrement utilisé

    'key' => env('APP_KEY'), // Clé de chiffrement principale récupérée depuis .env

    'previous_keys' => [ // Tableau des anciennes clés pour la rotation des clés
        ...array_filter( // Filtre les valeurs vides
            explode(',', (string) env('APP_PREVIOUS_KEYS', '')) // Sépare les clés par virgules
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver - Pilote du mode maintenance
    |--------------------------------------------------------------------------
    |
    | Ces options de configuration déterminent le pilote utilisé pour déterminer et
    | gérer le statut du "mode maintenance" de Laravel. Le pilote "cache" permettra
    | au mode maintenance d'être contrôlé sur plusieurs machines.
    |
    | Pilotes supportés: "file", "cache"
    |
    */

    'maintenance' => [ // Configuration du mode maintenance
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'), // Pilote de stockage du statut maintenance
        'store' => env('APP_MAINTENANCE_STORE', 'database'), // Store utilisé pour le pilote cache
    ],

]; // Fin du tableau de configuration
