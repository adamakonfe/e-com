<?php // Ouverture de la balise PHP

// Importation des contrôleurs nécessaires pour les routes web
use App\Http\Controllers\ProfileController; // Contrôleur pour la gestion du profil utilisateur
use App\Http\Controllers\ProductController; // Contrôleur pour la gestion des produits
use App\Http\Controllers\CartController; // Contrôleur pour la gestion du panier
use App\Http\Controllers\OrderController; // Contrôleur pour la gestion des commandes
use App\Http\Controllers\ReviewController; // Contrôleur pour la gestion des avis
use App\Http\Controllers\HomeController; // Contrôleur pour la page d'accueil
use App\Http\Controllers\WishlistController; // Contrôleur pour la gestion de la wishlist
use App\Http\Controllers\NotificationController; // Contrôleur pour la gestion des notifications
use Illuminate\Support\Facades\Route; // Facade pour la définition des routes

// Routes publiques accessibles sans authentification
Route::get('/', [HomeController::class, 'index'])->name('home'); // Page d'accueil principale
Route::redirect('/dashboard', '/')->name('dashboard'); // Redirection du dashboard vers l'accueil

// Routes des produits (consultation publique)
Route::get('/products', [ProductController::class, 'index'])->name('products.index'); // Liste des produits
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show'); // Détail d'un produit

// Routes protégées par authentification et vérification email
Route::middleware(['auth', 'verified'])->group(function () {
    // Route du tableau de bord utilisateur
    Route::get('/profile/dashboard', function () {
        return view('dashboard'); // Retourne la vue du dashboard
    })->name('user.dashboard'); // Nom de la route

    // Routes du profil utilisateur (CRUD)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // Formulaire d'édition profil
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // Mise à jour profil
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // Suppression compte

    // Routes du panier d'achat
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); // Affichage du panier
    Route::post('/cart/add/{product}', [CartController::class, 'store'])->name('cart.store'); // Ajout produit au panier
    Route::patch('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update'); // Mise à jour quantité
    Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])->name('cart.destroy'); // Suppression article

    // Routes de commande et checkout
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout'); // Page de commande
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store'); // Création commande
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // Liste des commandes
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show'); // Détail commande
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel'); // Annulation commande

    // Routes wishlist (liste de souhaits)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index'); // Affichage wishlist
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store'); // Ajout à la wishlist
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy'); // Suppression wishlist

    // Routes notifications utilisateur
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index'); // Liste notifications
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read'); // Marquer comme lu
}); // Fin du groupe de routes authentifiées

// Routes pour les avis (reviews) - authentification requise
Route::middleware(['auth'])->group(function () {
    // Soumettre un nouvel avis sur un produit
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store'); // Création d'un avis
    
    // Mettre à jour un avis existant (avec autorisation)
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->name('reviews.update') // Mise à jour avis
        ->middleware('can:update,review'); // Vérification des autorisations
    
    // Supprimer un avis (avec autorisation)
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy') // Suppression avis
        ->middleware('can:delete,review'); // Vérification des autorisations
}); // Fin du groupe de routes des avis

// Récupération des avis d'un produit (accessible publiquement)
Route::get('/products/{product}/reviews', [ReviewController::class, 'getProductReviews'])
    ->name('reviews.product'); // API pour récupérer les avis

// Routes d'administration (protégées par authentification et rôle admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Gestion CRUD des produits (sauf index et show qui sont publics)
    Route::resource('products', ProductController::class)->except(['index', 'show']);
    
    // Gestion administrative des commandes
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index'); // Liste admin commandes
    Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status'); // Mise à jour statut

    // Modération des avis - Approuver un avis
    Route::post('/reviews/{review}/approve', [ReviewController::class, 'approve'])
        ->name('reviews.approve'); // Approbation avis
    
    // Modération des avis - Rejeter un avis
    Route::post('/reviews/{review}/reject', [ReviewController::class, 'reject'])
        ->name('reviews.reject'); // Rejet avis
}); // Fin du groupe de routes d'administration

// Inclusion des routes d'authentification depuis le fichier auth.php
require __DIR__.'/auth.php';
