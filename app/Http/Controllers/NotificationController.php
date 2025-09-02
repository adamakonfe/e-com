<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation de la classe nécessaire pour le contrôleur Notification
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP

// Définition de la classe NotificationController qui gère les notifications utilisateur
class NotificationController extends Controller
{
    // Méthode pour afficher la liste des notifications de l'utilisateur
    public function index()
    {
        // Récupération des notifications de l'utilisateur connecté avec pagination
        $notifications = auth()->user()->notifications()->paginate(10);
        return view('notifications.index', compact('notifications')); // Retour de la vue avec les notifications
    } // Fin de la méthode index

    // Méthode pour marquer une notification comme lue
    public function markAsRead($id)
    {
        // Mise à jour de la notification spécifique pour la marquer comme lue
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return back(); // Redirection vers la page précédente
    } // Fin de la méthode markAsRead
} // Fin de la classe NotificationController