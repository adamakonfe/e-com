<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des middlewares
namespace App\Http\Middleware;

// Importation des classes nécessaires pour le middleware OptimizeResponse
use Closure; // Classe pour les fonctions anonymes (closures)
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Symfony\Component\HttpFoundation\Response; // Classe pour les réponses HTTP

// Définition de la classe OptimizeResponse qui optimise les réponses HTTP
class OptimizeResponse
{
    /**
     * Méthode pour traiter une requête entrante et optimiser la réponse
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request); // Exécution de la requête et récupération de la réponse
        
        // Ajout des headers de sécurité et performance à la réponse
        $response->headers->set('X-Frame-Options', 'DENY'); // Empêche l'affichage dans une iframe (protection clickjacking)
        $response->headers->set('X-Content-Type-Options', 'nosniff'); // Empêche le navigateur de deviner le type MIME
        $response->headers->set('X-XSS-Protection', '1; mode=block'); // Active la protection XSS du navigateur
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin'); // Contrôle les informations de référent
        
        // Configuration du cache pour les assets statiques (images, CSS, JS)
        if ($request->is('storage/*') || $request->is('css/*') || $request->is('js/*')) { // Si la requête concerne des assets
            $response->headers->set('Cache-Control', 'public, max-age=31536000'); // Cache public de 1 an (31536000 secondes)
        }
        
        return $response; // Retour de la réponse optimisée
    } // Fin de la méthode handle
} // Fin de la classe OptimizeResponse
