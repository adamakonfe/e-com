@if($review->status === 'approved')
<div class="border-b border-gray-200 pb-6">
    <div class="flex items-start space-x-4">
        <!-- Avatar utilisateur -->
        <div class="flex-shrink-0">
            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                <span class="text-indigo-600 font-medium text-sm">
                    {{ strtoupper(substr($review->user->name, 0, 1)) }}
                </span>
            </div>
        </div>
        
        <!-- Contenu de l'avis -->
        <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $review->user->name }}</p>
                    <div class="flex items-center mt-1">
                        <!-- Étoiles -->
                        <div class="flex items-center text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4" fill="{{ $i <= $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            @endfor
                        </div>
                        <span class="ml-2 text-sm text-gray-500">{{ $review->rating }}/5</span>
                    </div>
                </div>
                
                <!-- Date -->
                <div class="text-sm text-gray-500">
                    {{ $review->created_at->format('d/m/Y') }}
                </div>
            </div>
            
            <!-- Commentaire -->
            @if($review->comment)
                <div class="mt-3">
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $review->comment }}</p>
                </div>
            @endif
            
            <!-- Actions pour l'utilisateur propriétaire de l'avis -->
            @auth
                @if(auth()->id() === $review->user_id)
                    <div class="mt-4 flex items-center space-x-4">
                        <button type="button" class="text-indigo-600 hover:text-indigo-500 text-sm font-medium" onclick="editReview({{ $review->id }})">
                            Modifier
                        </button>
                        <button type="button" class="text-red-600 hover:text-red-500 text-sm font-medium" onclick="deleteReview({{ $review->id }})">
                            Supprimer
                        </button>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</div>

<!-- Formulaire de modification (caché par défaut) -->
@auth
    @if(auth()->id() === $review->user_id)
        <div id="editForm-{{ $review->id }}" class="hidden mt-4 bg-gray-50 rounded-lg p-4">
            <form action="{{ route('reviews.update', $review) }}" method="POST" class="edit-review-form">
                @csrf
                @method('PUT')
                
                <!-- Note par étoiles pour modification -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
                    <div class="flex items-center space-x-1">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="edit-star-rating text-{{ $i <= $review->rating ? 'yellow-400' : 'gray-300' }} hover:text-yellow-400 focus:outline-none" data-rating="{{ $i }}" data-review-id="{{ $review->id }}">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                            </button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" value="{{ $review->rating }}" class="edit-rating-input">
                </div>
                
                <!-- Commentaire pour modification -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire</label>
                    <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ $review->comment }}</textarea>
                </div>
                
                <!-- Boutons d'action -->
                <div class="flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50" onclick="cancelEdit({{ $review->id }})">
                        Annuler
                    </button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700">
                        Sauvegarder
                    </button>
                </div>
            </form>
        </div>
    @endif
@endauth

@push('scripts')
<script>
function editReview(reviewId) {
    document.getElementById('editForm-' + reviewId).classList.remove('hidden');
}

function cancelEdit(reviewId) {
    document.getElementById('editForm-' + reviewId).classList.add('hidden');
}

function deleteReview(reviewId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')) {
        fetch(`/reviews/${reviewId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Une erreur est survenue.');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la suppression.');
        });
    }
}

// Gestion des étoiles pour la modification
document.addEventListener('DOMContentLoaded', function() {
    const editStars = document.querySelectorAll('.edit-star-rating');
    
    editStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            const reviewId = this.getAttribute('data-review-id');
            const ratingInput = document.querySelector(`#editForm-${reviewId} .edit-rating-input`);
            const stars = document.querySelectorAll(`[data-review-id="${reviewId}"]`);
            
            ratingInput.value = rating;
            
            // Mettre à jour l'affichage des étoiles
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.remove('text-gray-300');
                    s.classList.add('text-yellow-400');
                } else {
                    s.classList.remove('text-yellow-400');
                    s.classList.add('text-gray-300');
                }
            });
        });
    });
    
    // Gestion de la soumission du formulaire de modification
    const editForms = document.querySelectorAll('.edit-review-form');
    editForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'Une erreur est survenue.');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la modification.');
            });
        });
    });
});
</script>
@endpush
@endif
