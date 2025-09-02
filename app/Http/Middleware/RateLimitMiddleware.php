<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des middlewares
namespace App\Http\Middleware;

// Importation des classes nécessaires pour le middleware RateLimitMiddleware
use Closure; // Classe pour les fonctions anonymes (closures)
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\RateLimiter; // Facade pour la limitation de taux

// Définition de la classe RateLimitMiddleware qui limite le nombre de requêtes par IP
class RateLimitMiddleware
{
    // Méthode pour traiter une requête et appliquer la limitation de taux
    public function handle(Request $request, Closure $next, $maxAttempts = 60, $decayMinutes = 1)
    {
        // Utilisation de l'adresse IP comme clé pour la limitation de taux
        $key = $request->ip();
        
        // Vérification si le nombre maximum de tentatives a été dépassé
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            // Réponse HTTP 429 Too Many Requests si le nombre maximum de tentatives est dépassé
            return response()->json(['error' => 'Trop de requêtes'], 429);
        }

        // Enregistrement d'une nouvelle tentative avec durée d'expiration
        RateLimiter::hit($key, $decayMinutes * 60); // Conversion minutes en secondes

        // Continuation vers le prochain middleware/contrôleur
        return $next($request);
    } // Fin de la méthode handle
} // Fin de la classe RateLimitMiddleware