<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReviewPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir les avis
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Review $review): bool
    {
        // Un utilisateur peut voir son propre avis ou tout avis approuvé
        return $user->id === $review->user_id || $review->status === 'approved';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Tout utilisateur authentifié peut créer un avis
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Review $review): bool
    {
        // Seul l'auteur de l'avis ou un administrateur peut le mettre à jour
        return $user->id === $review->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Review $review): bool
    {
        // Seul l'auteur de l'avis ou un administrateur peut le supprimer
        return $user->id === $review->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Review $review): bool
    {
        // Seul un administrateur peut restaurer un avis supprimé
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Review $review): bool
    {
        // Seul un administrateur peut supprimer définitivement un avis
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can approve the review.
     */
    public function approve(User $user, Review $review): bool
    {
        // Seul un administrateur peut approuver un avis
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can reject the review.
     */
    public function reject(User $user, Review $review): bool
    {
        // Seul un administrateur peut rejeter un avis
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can view pending reviews.
     */
    public function viewPending(User $user): bool
    {
        // Seul un administrateur peut voir les avis en attente
        return $user->isAdmin();
    }
}
