<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\Cache;
use App\Services\CacheService;

echo "=== Test des nouvelles fonctionnalités ===\n\n";

// Test 1: Cache
echo "1. Test du cache...\n";
try {
    Cache::put('test', 'valeur_test', 60);
    $value = Cache::get('test');
    echo "✅ Cache fonctionne: $value\n";
} catch (Exception $e) {
    echo "❌ Erreur cache: " . $e->getMessage() . "\n";
}

// Test 2: Redis
echo "\n2. Test Redis...\n";
try {
    $redis = new Redis();
    $redis->connect('127.0.0.1', 6379);
    $redis->set('test_redis', 'OK');
    $result = $redis->get('test_redis');
    echo "✅ Redis fonctionne: $result\n";
} catch (Exception $e) {
    echo "❌ Redis non disponible: " . $e->getMessage() . "\n";
    echo "💡 Exécutez: install-redis.bat\n";
}

// Test 3: Base de données
echo "\n3. Test base de données...\n";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=e_boutique', 'root', '');
    echo "✅ Base de données connectée\n";
    
    // Vérifier les nouvelles tables
    $tables = ['wishlists', 'notifications'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table $table existe\n";
        } else {
            echo "❌ Table $table manquante\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Erreur BDD: " . $e->getMessage() . "\n";
}

echo "\n=== Test terminé ===\n";