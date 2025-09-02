<?php // Ouverture de la balise PHP

// Importation de la classe Str pour les utilitaires de chaînes
use Illuminate\Support\Str;

// Retourne un tableau de configuration pour les connexions de base de données
return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name - Nom de connexion de base de données par défaut
    |--------------------------------------------------------------------------
    |
    | Ici vous pouvez spécifier laquelle des connexions de base de données ci-dessous
    | vous souhaitez utiliser comme connexion par défaut pour les opérations de base de données.
    | C'est la connexion qui sera utilisée sauf si une autre connexion
    | est explicitement spécifiée quand vous exécutez une requête/déclaration.
    |
    */

    'default' => env('DB_CONNECTION', 'sqlite'), // Connexion par défaut récupérée depuis .env, par défaut SQLite

    /*
    |--------------------------------------------------------------------------
    | Database Connections - Connexions de base de données
    |--------------------------------------------------------------------------
    |
    | Ci-dessous sont toutes les connexions de base de données définies pour votre application.
    | Un exemple de configuration est fourni pour chaque système de base de données
    | supporté par Laravel. Vous êtes libre d'ajouter/supprimer des connexions.
    |
    */

    'connections' => [ // Tableau des connexions disponibles

        'sqlite' => [ // Configuration pour SQLite
            'driver' => 'sqlite', // Pilote de base de données SQLite
            'url' => env('DB_URL'), // URL de connexion complète (optionnelle)
            'database' => env('DB_DATABASE', database_path('database.sqlite')), // Chemin vers le fichier SQLite
            'prefix' => '', // Préfixe des tables (vide par défaut)
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true), // Activation des contraintes de clés étrangères
            'busy_timeout' => null, // Timeout en cas de base verrouillée
            'journal_mode' => null, // Mode de journalisation SQLite
            'synchronous' => null, // Mode de synchronisation SQLite
        ],

        'mysql' => [ // Configuration pour MySQL
            'driver' => 'mysql', // Pilote de base de données MySQL
            'url' => env('DB_URL'), // URL de connexion complète (optionnelle)
            'host' => env('DB_HOST', '127.0.0.1'), // Adresse du serveur MySQL
            'port' => env('DB_PORT', '3306'), // Port de connexion MySQL
            'database' => env('DB_DATABASE', 'laravel'), // Nom de la base de données
            'username' => env('DB_USERNAME', 'root'), // Nom d'utilisateur MySQL
            'password' => env('DB_PASSWORD', ''), // Mot de passe MySQL
            'unix_socket' => env('DB_SOCKET', ''), // Socket Unix pour connexion locale
            'charset' => env('DB_CHARSET', 'utf8mb4'), // Jeu de caractères
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'), // Règles de tri
            'prefix' => '', // Préfixe des tables
            'prefix_indexes' => true, // Préfixer les index avec le préfixe des tables
            'strict' => true, // Mode strict SQL activé
            'engine' => null, // Moteur de stockage MySQL (InnoDB par défaut)
            'options' => extension_loaded('pdo_mysql') ? array_filter([ // Options PDO si extension chargée
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'), // Certificat SSL CA
            ]) : [], // Tableau vide si extension non disponible
        ],

        'mariadb' => [ // Configuration pour MariaDB
            'driver' => 'mariadb', // Pilote de base de données MariaDB
            'url' => env('DB_URL'), // URL de connexion complète (optionnelle)
            'host' => env('DB_HOST', '127.0.0.1'), // Adresse du serveur MariaDB
            'port' => env('DB_PORT', '3306'), // Port de connexion MariaDB
            'database' => env('DB_DATABASE', 'laravel'), // Nom de la base de données
            'username' => env('DB_USERNAME', 'root'), // Nom d'utilisateur MariaDB
            'password' => env('DB_PASSWORD', ''), // Mot de passe MariaDB
            'unix_socket' => env('DB_SOCKET', ''), // Socket Unix pour connexion locale
            'charset' => env('DB_CHARSET', 'utf8mb4'), // Jeu de caractères
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'), // Règles de tri
            'prefix' => '', // Préfixe des tables
            'prefix_indexes' => true, // Préfixer les index avec le préfixe des tables
            'strict' => true, // Mode strict SQL activé
            'engine' => null, // Moteur de stockage MariaDB
            'options' => extension_loaded('pdo_mysql') ? array_filter([ // Options PDO si extension chargée
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'), // Certificat SSL CA
            ]) : [], // Tableau vide si extension non disponible
        ],

        'pgsql' => [ // Configuration pour PostgreSQL
            'driver' => 'pgsql', // Pilote de base de données PostgreSQL
            'url' => env('DB_URL'), // URL de connexion complète (optionnelle)
            'host' => env('DB_HOST', '127.0.0.1'), // Adresse du serveur PostgreSQL
            'port' => env('DB_PORT', '5432'), // Port de connexion PostgreSQL
            'database' => env('DB_DATABASE', 'laravel'), // Nom de la base de données
            'username' => env('DB_USERNAME', 'root'), // Nom d'utilisateur PostgreSQL
            'password' => env('DB_PASSWORD', ''), // Mot de passe PostgreSQL
            'charset' => env('DB_CHARSET', 'utf8'), // Jeu de caractères
            'prefix' => '', // Préfixe des tables
            'prefix_indexes' => true, // Préfixer les index avec le préfixe des tables
            'search_path' => 'public', // Schéma de recherche par défaut
            'sslmode' => 'prefer', // Mode SSL préféré
        ],

        'sqlsrv' => [ // Configuration pour SQL Server
            'driver' => 'sqlsrv', // Pilote de base de données SQL Server
            'url' => env('DB_URL'), // URL de connexion complète (optionnelle)
            'host' => env('DB_HOST', 'localhost'), // Adresse du serveur SQL Server
            'port' => env('DB_PORT', '1433'), // Port de connexion SQL Server
            'database' => env('DB_DATABASE', 'laravel'), // Nom de la base de données
            'username' => env('DB_USERNAME', 'root'), // Nom d'utilisateur SQL Server
            'password' => env('DB_PASSWORD', ''), // Mot de passe SQL Server
            'charset' => env('DB_CHARSET', 'utf8'), // Jeu de caractères
            'prefix' => '', // Préfixe des tables
            'prefix_indexes' => true, // Préfixer les index avec le préfixe des tables
            // 'encrypt' => env('DB_ENCRYPT', 'yes'), // Chiffrement de la connexion (commenté)
            // 'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', 'false'), // Confiance certificat serveur (commenté)
        ],

    ], // Fin du tableau des connexions

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table - Table de référentiel des migrations
    |--------------------------------------------------------------------------
    |
    | Cette table garde une trace de toutes les migrations qui ont déjà été exécutées
    | pour votre application. En utilisant cette information, nous pouvons déterminer
    | lesquelles des migrations sur le disque n'ont pas encore été exécutées sur la base de données.
    |
    */

    'migrations' => [ // Configuration des migrations
        'table' => 'migrations', // Nom de la table des migrations
        'update_date_on_publish' => true, // Mettre à jour la date lors de la publication
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases - Bases de données Redis
    |--------------------------------------------------------------------------
    |
    | Redis est un magasin clé-valeur open source, rapide et avancé qui fournit
    | également un ensemble plus riche de commandes qu'un système clé-valeur typique
    | comme Memcached. Vous pouvez définir vos paramètres de connexion ici.
    |
    */

    'redis' => [ // Configuration Redis

        'client' => env('REDIS_CLIENT', 'phpredis'), // Client Redis à utiliser

        'options' => [ // Options globales Redis
            'cluster' => env('REDIS_CLUSTER', 'redis'), // Type de cluster Redis
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-database-'), // Préfixe des clés Redis
            'persistent' => env('REDIS_PERSISTENT', false), // Connexion persistante
        ],

        'default' => [ // Connexion Redis par défaut
            'url' => env('REDIS_URL'), // URL de connexion Redis complète
            'host' => env('REDIS_HOST', '127.0.0.1'), // Adresse du serveur Redis
            'username' => env('REDIS_USERNAME'), // Nom d'utilisateur Redis (optionnel)
            'password' => env('REDIS_PASSWORD'), // Mot de passe Redis (optionnel)
            'port' => env('REDIS_PORT', '6379'), // Port de connexion Redis
            'database' => env('REDIS_DB', '0'), // Numéro de base de données Redis
        ],

        'cache' => [ // Connexion Redis pour le cache
            'url' => env('REDIS_URL'), // URL de connexion Redis complète
            'host' => env('REDIS_HOST', '127.0.0.1'), // Adresse du serveur Redis
            'username' => env('REDIS_USERNAME'), // Nom d'utilisateur Redis (optionnel)
            'password' => env('REDIS_PASSWORD'), // Mot de passe Redis (optionnel)
            'port' => env('REDIS_PORT', '6379'), // Port de connexion Redis
            'database' => env('REDIS_CACHE_DB', '1'), // Base de données Redis dédiée au cache
        ],

    ], // Fin de la configuration Redis

]; // Fin du tableau de configuration
