<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'T-shirt Premium Coton',
                'description' => 'T-shirt en coton biologique de haute qualité, confortable et durable. Parfait pour un usage quotidien.',
                'price' => 29.99,
                'brand' => 'EcoWear',
                'category' => 'Vêtements',
                'stock' => 50,
                'size' => 'S,M,L,XL',
                'color' => 'Blanc,Noir,Gris',
                'image' => 'products/tshirt-premium.jpg',
                'created_at' => now()->subDays(5),
            ],
            [
                'name' => 'Jeans Slim Fit',
                'description' => 'Jean slim fit moderne avec une coupe parfaite. Fabriqué avec du denim de qualité supérieure.',
                'price' => 79.99,
                'compare_price' => 99.99,
                'brand' => 'DenimCo',
                'category' => 'Vêtements',
                'stock' => 30,
                'size' => '28,30,32,34,36',
                'color' => 'Bleu foncé,Noir',
                'image' => 'products/jeans-slim.jpg',
                'created_at' => now()->subDays(3),
            ],
            [
                'name' => 'Sneakers Sport',
                'description' => 'Chaussures de sport confortables avec semelle amortissante. Idéales pour la course et les activités sportives.',
                'price' => 89.99,
                'brand' => 'SportMax',
                'category' => 'Chaussures',
                'stock' => 25,
                'size' => '39,40,41,42,43,44',
                'color' => 'Blanc,Noir,Rouge',
                'image' => 'products/sneakers-sport.jpg',
                'created_at' => now()->subDays(1),
            ],
            [
                'name' => 'Veste en Cuir',
                'description' => 'Veste en cuir véritable de style vintage. Un classique intemporel pour un look sophistiqué.',
                'price' => 199.99,
                'compare_price' => 249.99,
                'brand' => 'LeatherCraft',
                'category' => 'Vêtements',
                'stock' => 15,
                'size' => 'S,M,L,XL',
                'color' => 'Noir,Marron',
                'image' => 'products/veste-cuir.jpg',
                'created_at' => now()->subDays(7),
            ],
            [
                'name' => 'Montre Connectée',
                'description' => 'Montre intelligente avec suivi de la santé, GPS intégré et autonomie de 7 jours.',
                'price' => 299.99,
                'brand' => 'TechTime',
                'category' => 'Électronique',
                'stock' => 20,
                'color' => 'Noir,Argent,Or',
                'image' => 'products/montre-connectee.jpg',
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'Sac à Dos Urbain',
                'description' => 'Sac à dos moderne avec compartiment pour ordinateur portable et design anti-vol.',
                'price' => 59.99,
                'brand' => 'UrbanBag',
                'category' => 'Accessoires',
                'stock' => 40,
                'color' => 'Noir,Gris,Bleu marine',
                'image' => 'products/sac-dos-urbain.jpg',
                'created_at' => now()->subDays(4),
            ],
            [
                'name' => 'Casque Audio Bluetooth',
                'description' => 'Casque sans fil avec réduction de bruit active et qualité sonore exceptionnelle.',
                'price' => 149.99,
                'compare_price' => 179.99,
                'brand' => 'SoundPro',
                'category' => 'Électronique',
                'stock' => 35,
                'color' => 'Noir,Blanc',
                'image' => 'products/casque-bluetooth.jpg',
                'created_at' => now()->subDays(6),
            ],
            [
                'name' => 'Robe d\'Été Fleurie',
                'description' => 'Robe légère et élégante avec motifs floraux, parfaite pour les beaux jours.',
                'price' => 49.99,
                'brand' => 'SummerStyle',
                'category' => 'Vêtements',
                'stock' => 25,
                'size' => 'XS,S,M,L,XL',
                'color' => 'Rose,Bleu,Jaune',
                'image' => 'products/robe-ete.jpg',
                'created_at' => now()->subDays(8),
            ],
        ];

        // Créer le répertoire products s'il n'existe pas
        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products');
        }

        // URLs d'images de démonstration (Unsplash)
        $imageUrls = [
            'tshirt-premium.jpg' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop',
            'jeans-slim.jpg' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=400&fit=crop',
            'sneakers-sport.jpg' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=400&fit=crop',
            'veste-cuir.jpg' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=400&fit=crop',
            'montre-connectee.jpg' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop',
            'sac-dos-urbain.jpg' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop',
            'casque-bluetooth.jpg' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop',
            'robe-ete.jpg' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400&h=400&fit=crop',
        ];

        // Télécharger les images
        foreach ($imageUrls as $filename => $url) {
            try {
                $response = Http::withOptions([
                    'verify' => false, // Désactiver la vérification SSL pour le développement
                ])->timeout(30)->get($url);
                
                if ($response->successful()) {
                    Storage::disk('public')->put("products/{$filename}", $response->body());
                    $this->command->info("Image téléchargée: {$filename}");
                } else {
                    $this->command->warn("Erreur HTTP {$response->status()} pour l'image {$filename}");
                }
            } catch (\Exception $e) {
                $this->command->warn("Impossible de télécharger l'image {$filename}: " . $e->getMessage());
            }
        }

        foreach ($products as $productData) {
            Product::create($productData);
        }

        $this->command->info('Produits créés avec succès avec leurs images !');
    }
}
