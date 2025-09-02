<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Profile
use App\Http\Requests\ProfileUpdateRequest; // Requête personnalisée pour la validation du profil
use Illuminate\Http\RedirectResponse; // Type de retour pour les redirections
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Auth; // Facade pour l'authentification
use Illuminate\Support\Facades\Redirect; // Facade pour les redirections
use Illuminate\View\View; // Type de retour pour les vues

// Définition de la classe ProfileController qui gère le profil utilisateur
class ProfileController extends Controller
{
    /**
     * Méthode pour afficher le formulaire d'édition du profil utilisateur
     */
    public function edit(Request $request): View
    {
        // Retour de la vue d'édition avec les données utilisateur
        return view('profile.edit', [
            'user' => $request->user(), // Utilisateur connecté depuis la requête
        ]);
    } // Fin de la méthode edit

    /**
     * Méthode pour mettre à jour les informations du profil utilisateur
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Remplissage des données utilisateur avec les données validées
        $request->user()->fill($request->validated());

        // Vérification si l'email a été modifié
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null; // Réinitialise la vérification email
        }

        // Sauvegarde des modifications en base de données
        $request->user()->save();

        // Redirection vers la page d'édition avec message de succès
        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    } // Fin de la méthode update

    /**
     * Méthode pour supprimer le compte utilisateur
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Validation du mot de passe pour confirmer la suppression
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'], // Mot de passe actuel obligatoire
        ]);

        $user = $request->user(); // Récupération de l'utilisateur connecté

        Auth::logout(); // Déconnexion de l'utilisateur

        $user->delete(); // Suppression du compte utilisateur

        $request->session()->invalidate(); // Invalidation de la session
        $request->session()->regenerateToken(); // Régénération du token CSRF

        // Redirection vers la page d'accueil
        return Redirect::to('/');
    } // Fin de la méthode destroy
} // Fin de la classe ProfileController
