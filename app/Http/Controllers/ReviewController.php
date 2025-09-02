<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Review
use App\Models\Product; // Modèle Product pour les informations produit
use App\Models\Review; // Modèle Review pour les opérations CRUD des avis
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Auth; // Facade pour l'authentification
use Illuminate\Support\Facades\Validator; // Facade pour la validation des données

// Définition de la classe ReviewController qui gère les avis clients
class ReviewController extends Controller
{
    /**
     * Méthode pour enregistrer un nouvel avis en base de données
     */
    public function store(Request $request, Product $product)
    {
        // Vérification si l'utilisateur est connecté
        if (!Auth::check()) {
            return response()->json([ // Réponse JSON pour requête AJAX
                'success' => false, // Statut d'échec
                'message' => 'Vous devez être connecté pour laisser un avis.', // Message d'erreur
                'redirect' => route('login') // URL de redirection vers la connexion
            ], 401); // Code HTTP 401 Unauthorized
        }

        // Vérification si l'utilisateur a déjà laissé un avis pour ce produit
        if ($product->reviews()->where('user_id', Auth::id())->exists()) {
            return response()->json([ // Réponse JSON d'erreur
                'success' => false, // Statut d'échec
                'message' => 'Vous avez déjà laissé un avis pour ce produit.' // Message d'erreur
            ], 422); // Code HTTP 422 Unprocessable Entity
        }

        // Validation des données soumises
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5', // Note obligatoire entre 1 et 5
            'comment' => 'nullable|string|max:1000', // Commentaire optionnel, max 1000 caractères
        ]);

        // Vérification des erreurs de validation
        if ($validator->fails()) {
            return response()->json([ // Réponse JSON avec erreurs
                'success' => false, // Statut d'échec
                'errors' => $validator->errors() // Liste des erreurs de validation
            ], 422); // Code HTTP 422 Unprocessable Entity
        }

        // Création de l'avis avec les données validées
        $review = new Review([
            'user_id' => Auth::id(), // ID de l'utilisateur connecté
            'rating' => $request->rating, // Note donnée
            'comment' => $request->comment, // Commentaire (peut être null)
            'status' => 'pending', // Statut en attente de modération
        ]);

        // Association et sauvegarde de l'avis au produit
        $product->reviews()->save($review);

        // Réponse JSON de succès avec les données de l'avis
        return response()->json([
            'success' => true, // Statut de succès
            'message' => 'Votre avis a été soumis avec succès et est en attente de modération.', // Message de confirmation
            'review' => [ // Données de l'avis créé
                'id' => $review->id, // ID de l'avis
                'user_name' => Auth::user()->name, // Nom de l'utilisateur
                'rating' => $review->rating, // Note donnée
                'comment' => $review->comment, // Commentaire
                'created_at' => $review->created_at->diffForHumans(), // Date formatée
                'status' => $review->status, // Statut de l'avis
            ]
        ]);
    } // Fin de la méthode store

    /**
     * Méthode pour mettre à jour un avis existant
     */
    public function update(Request $request, Review $review)
    {
        // Vérification des autorisations (auteur de l'avis ou administrateur)
        if (Auth::id() !== $review->user_id && !Auth::user()->isAdmin()) {
            return response()->json([ // Réponse JSON d'erreur d'autorisation
                'success' => false, // Statut d'échec
                'message' => 'Vous n\'êtes pas autorisé à modifier cet avis.' // Message d'erreur
            ], 403); // Code HTTP 403 Forbidden
        }

        // Validation des données de mise à jour
        $validator = Validator::make($request->all(), [
            'rating' => 'sometimes|integer|min:1|max:5', // Note optionnelle entre 1 et 5
            'comment' => 'nullable|string|max:1000', // Commentaire optionnel
        ]);

        // Vérification des erreurs de validation
        if ($validator->fails()) {
            return response()->json([ // Réponse JSON avec erreurs
                'success' => false, // Statut d'échec
                'errors' => $validator->errors() // Liste des erreurs
            ], 422); // Code HTTP 422 Unprocessable Entity
        }

        // Mise à jour de l'avis avec les nouvelles données
        $review->update([
            'rating' => $request->has('rating') ? $request->rating : $review->rating, // Nouvelle note ou ancienne
            'comment' => $request->has('comment') ? $request->comment : $review->comment, // Nouveau commentaire ou ancien
            'status' => 'pending', // Remise en attente de modération après modification
        ]);

        // Réponse JSON de succès
        return response()->json([
            'success' => true, // Statut de succès
            'message' => 'Votre avis a été mis à jour avec succès et est en attente de modération.', // Message de confirmation
            'review' => $review->fresh() // Données actualisées de l'avis
        ]);
    } // Fin de la méthode update

    /**
     * Méthode pour supprimer un avis
     */
    public function destroy(Review $review)
    {
        // Vérification des autorisations (auteur de l'avis ou administrateur)
        if (Auth::id() !== $review->user_id && !Auth::user()->isAdmin()) {
            return response()->json([ // Réponse JSON d'erreur d'autorisation
                'success' => false, // Statut d'échec
                'message' => 'Vous n\'êtes pas autorisé à supprimer cet avis.' // Message d'erreur
            ], 403); // Code HTTP 403 Forbidden
        }

        $review->delete(); // Suppression de l'avis de la base de données

        // Réponse JSON de succès
        return response()->json([
            'success' => true, // Statut de succès
            'message' => 'L\'avis a été supprimé avec succès.' // Message de confirmation
        ]);
    } // Fin de la méthode destroy

    /**
     * Méthode d'administration : Approuver un avis
     */
    public function approve(Review $review)
    {
        $this->authorize('update', $review); // Vérification des autorisations admin

        $review->update(['status' => 'approved']); // Changement du statut vers approuvé

        // Réponse JSON de succès
        return response()->json([
            'success' => true, // Statut de succès
            'message' => 'L\'avis a été approuvé avec succès.' // Message de confirmation
        ]);
    } // Fin de la méthode approve

    /**
     * Méthode d'administration : Rejeter un avis
     */
    public function reject(Review $review)
    {
        $this->authorize('update', $review); // Vérification des autorisations admin

        $review->update(['status' => 'rejected']); // Changement du statut vers rejeté

        // Réponse JSON de succès
        return response()->json([
            'success' => true, // Statut de succès
            'message' => 'L\'avis a été rejeté avec succès.' // Message de confirmation
        ]);
    } // Fin de la méthode reject

    /**
     * Méthode pour récupérer les avis d'un produit (API)
     */
    public function getProductReviews(Product $product)
    {
        // Récupération des avis approuvés avec pagination
        $reviews = $product->reviews()
            ->with('user:id,name') // Charge uniquement l'ID et le nom de l'utilisateur
            ->where('status', 'approved') // Filtre uniquement les avis approuvés
            ->orderBy('created_at', 'desc') // Tri par date décroissante
            ->paginate(5); // Pagination de 5 avis par page

        // Réponse JSON avec les données des avis
        return response()->json([
            'success' => true, // Statut de succès
            'reviews' => $reviews, // Liste paginée des avis
            'average_rating' => $product->reviews()->where('status', 'approved')->avg('rating'), // Note moyenne
            'total_reviews' => $product->reviews()->where('status', 'approved')->count(), // Nombre total d'avis
        ]);
    } // Fin de la méthode getProductReviews
} // Fin de la classe ReviewController
