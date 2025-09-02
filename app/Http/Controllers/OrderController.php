<?php // Ouverture de la balise PHP

// Déclaration de l'espace de noms pour organiser les classes des contrôleurs
namespace App\Http\Controllers;

// Importation des classes nécessaires pour le contrôleur Order
use App\Models\Order; // Modèle Order pour les opérations CRUD des commandes
use App\Models\OrderItem; // Modèle OrderItem pour les articles de commande
use App\Models\Product; // Modèle Product pour les informations produit
use Illuminate\Http\Request; // Classe pour gérer les requêtes HTTP
use Illuminate\Support\Facades\Auth; // Facade pour l'authentification
use Illuminate\Support\Facades\DB; // Facade pour les transactions de base de données

// Définition de la classe OrderController qui gère les commandes
class OrderController extends Controller
{
    // Méthode pour afficher la liste des commandes de l'utilisateur
    public function index()
    {
        // Récupération des commandes de l'utilisateur avec pagination
        $orders = Auth::user()->orders()->with('items.product')->latest()->paginate(10);
        return view('orders.index', compact('orders')); // Retour de la vue avec les commandes
    } // Fin de la méthode index

    // Méthode pour afficher une commande spécifique
    public function show(Order $order)
    {
        $this->authorize('view', $order); // Vérification des autorisations (policy)
        
        $order->load('items.product'); // Chargement des articles et produits associés
        return view('orders.show', compact('order')); // Retour de la vue détail commande
    } // Fin de la méthode show

    // Méthode pour créer une nouvelle commande à partir du panier
    public function store(Request $request)
    {
        $user = Auth::user(); // Récupération de l'utilisateur connecté
        $cartItems = $user->cartItems()->with('product')->get(); // Articles du panier avec produits

        // Vérification si le panier est vide
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index') // Redirection vers le panier
                ->with('error', 'Votre panier est vide'); // Message d'erreur
        }

        // Vérification du stock avant de passer la commande
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) { // Si quantité demandée > stock disponible
                return redirect()->route('cart.index') // Redirection vers le panier
                    ->with('error', "Désolé, le produit {$item->product->name} n'est plus disponible en quantité suffisante");
            }
        }

        // Exécution de la commande dans une transaction pour garantir la cohérence
        return DB::transaction(function () use ($user, $cartItems, $request) {
            // Création de la commande principale
            $order = $user->orders()->create([
                'total' => $cartItems->sum(fn($item) => $item->quantity * $item->product->price), // Calcul du total
                'shipping_address' => $request->shipping_address, // Adresse de livraison
                'billing_address' => $request->billing_address ?? $request->shipping_address, // Adresse de facturation (par défaut = livraison)
                'payment_method' => $request->payment_method, // Méthode de paiement
                'status' => 'en_attente', // Statut initial
            ]);

            // Ajout des articles à la commande
            foreach ($cartItems as $item) {
                $order->items()->create([ // Création d'un article de commande
                    'product_id' => $item->product_id, // ID du produit
                    'quantity' => $item->quantity, // Quantité commandée
                    'price' => $item->product->price, // Prix au moment de la commande
                    'size' => $item->size, // Taille sélectionnée
                    'color' => $item->color, // Couleur sélectionnée
                ]);

                // Mise à jour du stock du produit
                $item->product->decrement('stock', $item->quantity);
            }

            // Suppression de tous les articles du panier après commande
            $user->cartItems()->delete();

            // Note : Ici vous pourriez ajouter l'intégration avec un service de paiement

            // Redirection vers la commande créée avec message de succès
            return redirect()->route('orders.show', $order)
                ->with('success', 'Votre commande a été passée avec succès !');
        }); // Fin de la transaction
    } // Fin de la méthode store

    // Méthode pour annuler une commande
    public function cancel(Order $order)
    {
        $this->authorize('update', $order); // Vérification des autorisations

        // Vérification si la commande peut être annulée
        if (!in_array($order->status, ['en_attente', 'payée'])) {
            return back()->with('error', 'Cette commande ne peut plus être annulée');
        }

        // Annulation dans une transaction pour garantir la cohérence
        DB::transaction(function () use ($order) {
            // Remise en stock des produits
            foreach ($order->items as $item) {
                $item->product->increment('stock', $item->quantity); // Remet la quantité en stock
            }

            $order->update(['status' => 'annulée']); // Mise à jour du statut
        }); // Fin de la transaction

        return back()->with('success', 'Commande annulée avec succès'); // Message de succès
    } // Fin de la méthode cancel
} // Fin de la classe OrderController
