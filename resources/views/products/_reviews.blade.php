@push('styles')
<style>
    .rating {
        direction: rtl;
        unicode-bidi: bidi-override;
    }
    .rating input {
        display: none;
    }
    .rating label {
        color: #ddd;
        font-size: 1.5rem;
        padding: 0 0.2rem;
        cursor: pointer;
    }
    .rating label:hover,
    .rating label:hover ~ label,
    .rating input:checked ~ label {
        color: #f5b301;
    }
    .rating label:before {
        content: '★';
    }
    .review-card {
        border-left: 3px solid #4f46e5;
    }
</style>
@endpush

<div class="mt-12" id="reviews">
    <h3 class="text-2xl font-bold mb-6">Avis clients</h3>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Résumé des notes -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="text-center mb-4">
                    <div class="text-5xl font-bold text-indigo-600">{{ number_format($product->reviews_avg_rating, 1) }}</div>
                    <div class="flex justify-center my-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($product->reviews_avg_rating))
                                <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @elseif($i - 0.5 <= $product->reviews_avg_rating)
                                <div class="relative">
                                    <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <div class="absolute top-0 left-0 w-1/2 h-full overflow-hidden">
                                        <svg class="w-6 h-6 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    </div>
                                </div>
                            @else
                                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endif
                        @endfor
                    </div>
                    <p class="text-sm text-gray-500">Basé sur {{ $product->reviews_count }} avis</p>
                </div>

                <div class="space-y-2 mt-6">
                    @for($i = 5; $i >= 1; $i--)
                        @php
                            $count = $product->reviews->where('rating', $i)->count();
                            $percentage = $product->reviews_count > 0 ? ($count / $product->reviews_count) * 100 : 0;
                        @endphp
                        <div class="flex items-center">
                            <span class="text-sm font-medium w-8">{{ $i }} <span class="text-yellow-400">★</span></span>
                            <div class="flex-1 h-2.5 bg-gray-200 rounded-full mx-2">
                                <div class="h-2.5 bg-yellow-400 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-sm text-gray-500 w-8 text-right">{{ $count }}</span>
                        </div>
                    @endfor
                </div>

                @auth
                    @if(!$userHasReviewed && $canReview)
                        <button onclick="document.getElementById('review-form').scrollIntoView({ behavior: 'smooth' })" 
                                class="mt-6 w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                            Laisser un avis
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" 
                       class="mt-6 inline-block w-full text-center bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                        Connectez-vous pour laisser un avis
                    </a>
                @endauth
            </div>
        </div>

        <!-- Liste des avis -->
        <div class="lg:col-span-2">
            @if($reviews->count() > 0)
                <div class="space-y-6">
                    @foreach($reviews as $review)
                        <div class="bg-white rounded-lg shadow p-6 review-card">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold">{{ $review->user->name }}</h4>
                                    <div class="flex items-center mt-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endif
                                        @endfor
                                        <span class="ml-2 text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                @if(auth()->id() === $review->user_id)
                                    <div class="flex space-x-2">
                                        <button onclick="editReview({{ $review->id }})" class="text-indigo-600 hover:text-indigo-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                            
                            @if($review->comment)
                                <p class="mt-3 text-gray-700">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $reviews->links() }}
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <h3 class="mt-2 text-lg font-medium text-gray-900">Aucun avis pour le moment</h3>
                    <p class="mt-1 text-gray-500">Soyez le premier à laisser un avis sur ce produit.</p>
                    @guest
                        <div class="mt-6
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Connectez-vous pour laisser un avis
                        </a>
                    </div>
                    @endguest
                </div>
            @endif

            <!-- Formulaire d'ajout/mise à jour d'avis -->
            @auth
                @if($canReview)
                    <div id="review-form" class="mt-8 bg-white rounded-lg shadow p-6">
                        <h4 class="text-lg font-medium mb-4">{{ $userHasReviewed ? 'Modifier votre avis' : 'Laissez un avis' }}</h4>
                        <form action="{{ $userHasReviewed ? route('reviews.update', $userReview) : route('reviews.store', $product) }}" 
                              method="POST" 
                              id="reviewForm">
                            @csrf
                            @if($userHasReviewed)
                                @method('PUT')
                            @endif
                            
                            <!-- Note -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Votre note</label>
                                <div class="rating">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" 
                                               {{ ($userHasReviewed && $userReview->rating == $i) ? 'checked' : '' }} 
                                               {{ !$userHasReviewed && $i == 5 ? 'checked' : '' }} 
                                               required>
                                        <label for="star{{ $i }}" title="{{ $i }} étoile(s)"></label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Commentaire -->
                            <div class="mb-4">
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Votre avis (optionnel)</label>
                                <textarea id="comment" name="comment" rows="4" 
                                          class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border border-gray-300 rounded-md p-2"
                                          placeholder="Décrivez votre expérience avec ce produit...">{{ $userHasReviewed ? $userReview->comment : old('comment') }}</textarea>
                                @error('comment')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Bouton de soumission -->
                            <div class="flex justify-end">
                                @if($userHasReviewed)
                                    <button type="button" 
                                            onclick="cancelEdit()" 
                                            class="mr-3 inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Annuler
                                    </button>
                                @endif
                                <button type="submit" 
                                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ $userHasReviewed ? 'Mettre à jour' : 'Soumettre l\'avis' }}
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            @else
                <div class="mt-8 bg-white rounded-lg shadow p-6 text-center">
                    <p class="text-gray-600 mb-4">Vous devez être connecté pour laisser un avis.</p>
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Connectez-vous
                    </a>
                    <span class="mx-2 text-gray-400">ou</span>
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        Créez un compte
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fonction pour éditer un avis
    function editReview(reviewId) {
        // Récupérer l'avis via AJAX
        fetch(`/reviews/${reviewId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour le formulaire avec les données de l'avis
                    document.querySelector('input[name="rating"][value="' + data.review.rating + '"]').checked = true;
                    document.getElementById('comment').value = data.review.comment || '';
                    
                    // Faire défiler jusqu'au formulaire
                    document.getElementById('review-form').scrollIntoView({ behavior: 'smooth' });
                    
                    // Mettre à jour l'action du formulaire pour la mise à jour
                    const form = document.getElementById('reviewForm');
                    form.action = `/reviews/${reviewId}`;
                    form.querySelector('input[name="_method"]').value = 'PUT';
                    
                    // Changer le texte du bouton de soumission
                    form.querySelector('button[type="submit"]').textContent = 'Mettre à jour';
                }
            })
            .catch(error => {
                console.error('Erreur lors de la récupération de l\'avis:', error);
            });
    }
    
    // Fonction pour annuler l'édition
    function cancelEdit() {
        const form = document.getElementById('reviewForm');
        form.reset();
        form.action = '{{ route("reviews.store", $product) }}';
        form.querySelector('input[name="_method"]').value = 'POST';
        form.querySelector('button[type="submit"]').textContent = 'Soumettre l\'avis';
        
        // Cochez à nouveau 5 étoiles par défaut
        document.querySelector('input[name="rating"][value="5"]').checked = true;
    }
    
    // Gestion de la soumission du formulaire en AJAX
    document.getElementById('reviewForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const url = form.action;
        const method = form.querySelector('input[name="_method"]')?.value || 'POST';
        
        fetch(url, {
            method: method === 'GET' ? 'GET' : 'POST',
            body: method === 'GET' ? null : formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recharger la page pour voir les changements
                window.location.reload();
            } else {
                // Afficher les erreurs de validation
                if (data.errors) {
                    // Gérer les erreurs de validation ici
                    console.error('Erreurs de validation:', data.errors);
                }
            }
        })
        .catch(error => {
            console.error('Erreur lors de la soumission du formulaire:', error);
        });
    });
</script>
@endpush
