<?php // Ouverture de la balise PHP

// Importation des contrôleurs d'authentification nécessaires
use App\Http\Controllers\Auth\AuthenticatedSessionController; // Contrôleur pour la gestion des sessions (login/logout)
use App\Http\Controllers\Auth\ConfirmablePasswordController; // Contrôleur pour la confirmation de mot de passe
use App\Http\Controllers\Auth\EmailVerificationNotificationController; // Contrôleur pour les notifications de vérification email
use App\Http\Controllers\Auth\EmailVerificationPromptController; // Contrôleur pour l'invite de vérification email
use App\Http\Controllers\Auth\NewPasswordController; // Contrôleur pour la réinitialisation de mot de passe
use App\Http\Controllers\Auth\PasswordController; // Contrôleur pour la mise à jour de mot de passe
use App\Http\Controllers\Auth\PasswordResetLinkController; // Contrôleur pour les liens de réinitialisation
use App\Http\Controllers\Auth\RegisteredUserController; // Contrôleur pour l'inscription des utilisateurs
use App\Http\Controllers\Auth\VerifyEmailController; // Contrôleur pour la vérification d'email
use Illuminate\Support\Facades\Route; // Facade pour la définition des routes

// Routes accessibles uniquement aux invités (utilisateurs non connectés)
Route::middleware('guest')->group(function () {
    // Routes d'inscription
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register'); // Affichage du formulaire d'inscription

    Route::post('register', [RegisteredUserController::class, 'store']); // Traitement de l'inscription

    // Routes de connexion
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login'); // Affichage du formulaire de connexion

    Route::post('login', [AuthenticatedSessionController::class, 'store']); // Traitement de la connexion

    // Routes de réinitialisation de mot de passe
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request'); // Formulaire de demande de réinitialisation

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email'); // Envoi du lien de réinitialisation par email

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset'); // Formulaire de nouveau mot de passe avec token

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store'); // Enregistrement du nouveau mot de passe
}); // Fin du groupe de routes pour invités

// Routes accessibles uniquement aux utilisateurs authentifiés
Route::middleware('auth')->group(function () {
    // Routes de vérification d'email
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice'); // Page d'invite de vérification email

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1']) // Lien signé avec limitation de taux (6 tentatives par minute)
        ->name('verification.verify'); // Vérification de l'email via lien

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1') // Limitation de taux pour éviter le spam
        ->name('verification.send'); // Renvoi de l'email de vérification

    // Routes de confirmation de mot de passe (pour actions sensibles)
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm'); // Formulaire de confirmation de mot de passe

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']); // Traitement de la confirmation

    // Route de mise à jour du mot de passe
    Route::put('password', [PasswordController::class, 'update'])->name('password.update'); // Changement de mot de passe

    // Route de déconnexion
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout'); // Déconnexion de l'utilisateur
}); // Fin du groupe de routes pour utilisateurs authentifiés
