@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="md:flex">
            <!-- Galerie d'images -->
            <div class="md:w-1/2 p-4">
                <div class="mb-4">
                    @if($product->image)
                        <img id="mainImage" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto rounded-lg">
                    @else
                        <div class="bg-gray-200 h-64 flex items-center justify-center rounded-lg">
                            <span class="text-gray-400">Aucune image disponible</span>
                        </div>
                    @endif
                </div>
                <!-- Miniatures (à implémenter si plusieurs images) -->
                <div class="flex space-x-2">
                    <div class="w-16 h-16 border rounded cursor-pointer hover:border-indigo-500">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : '#' }}" alt="" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Détails du produit -->
            <div class="md:w-1/2 p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h1>
                <p class="text-gray-500 text-sm mb-4">Marque: {{ $product->brand }}</p>
                
                <div class="flex items-center mb-4">
                    @if ($product->review_count > 0)
                        <div class="flex items-center text-yellow-400">
                            @php $rating = round($product->average_rating); @endphp
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5" fill="{{ $i <= $rating ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                </svg>
                            @endfor
                        </div>
                        <a href="#reviews" class="ml-2 text-sm text-gray-500 hover:text-indigo-600">({{ $product->review_count }} {{ Str::plural('avis', $product->review_count) }})</a>
                    @else
                        <span class="text-sm text-gray-500">Aucun avis pour le moment.</span>
                    @endif
                </div>

                <div class="mb-6">
                    <span class="text-3xl font-bold text-indigo-600">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                    @if($product->compare_price)
                        <span class="ml-2 text-gray-400 line-through">{{ number_format($product->compare_price, 2, ',', ' ') }} €</span>
                        <span class="ml-2 text-green-600 font-medium">-{{ number_format((1 - $product->price / $product->compare_price) * 100, 0) }}%</span>
                    @endif
                </div>

                <p class="text-gray-700 mb-6">{{ $product->description }}</p>

                <!-- Sélecteur de taille -->
                @if($product->size)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Taille</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $product->size) as $size)
                            <button type="button" class="size-selector border rounded-md px-4 py-2 text-sm font-medium hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" data-size="{{ trim($size) }}">
                                {{ trim($size) }}
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Sélecteur de couleur -->
                @if($product->color)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Couleur</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $product->color) as $color)
                            @php
                                $colorName = strtolower(trim($color));
                                $colorMap = [
                                    'noir' => '#000', 'blanc' => '#fff', 'rouge' => '#ef4444',
                                    'bleu' => '#3b82f6', 'vert' => '#10b981', 'jaune' => '#f59e0b',
                                    'rose' => '#ec4899', 'violet' => '#8b5cf6', 'orange' => '#f97316',
                                    'gris' => '#6b7280', 'marron' => '#92400e', 'argent' => '#d1d5db', 'or' => '#f59e0b'
                                ];
                                $bgColor = $colorMap[$colorName] ?? '#9ca3af';
                            @endphp
                            <button type="button" class="color-selector w-8 h-8 rounded-full border-2 border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" data-color="{{ trim($color) }}" title="{{ trim($color) }}" style="background-color: {{ $bgColor }}">
                            </button>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Formulaire d'ajout au panier -->
                <form action="{{ route('cart.store', $product) }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="selectedSize" id="selectedSize">
                    <input type="hidden" name="selectedColor" id="selectedColor">
                    
                    <!-- Sélecteur de quantité -->
                    <div class="flex items-center space-x-4">
                        <label for="quantity" class="text-sm font-medium text-gray-900">Quantité:</label>
                        <div class="flex items-center border rounded-md">
                            <button type="button" class="quantity-btn px-3 py-1 text-gray-600 hover:text-gray-800" data-action="decrease">-</button>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center border-0 focus:ring-0">
                            <button type="button" class="quantity-btn px-3 py-1 text-gray-600 hover:text-gray-800" data-action="increase">+</button>
                        </div>
                        <span class="text-sm text-gray-500">({{ $product->stock }} en stock)</span>
                    </div>
                    
                    <!-- Message d'erreur -->
                    <div id="selectionError" class="text-red-500 text-sm hidden">
                        Veuillez sélectionner une taille avant d'ajouter au panier.
                    </div>
                    
                    <!-- Bouton d'ajout au panier -->
                    <button type="submit" id="addToCartBtn" class="w-full bg-indigo-600 text-white py-3 px-6 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed" {{ $product->stock <= 0 ? 'disabled' : '' }} {{ $product->size ? 'disabled' : '' }}>
                        @if($product->stock > 0)
                            Ajouter au panier
                        @else
                            Rupture de stock
                        @endif
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Section Avis et Produits Similaires -->
<div class="mt-12">
    <div id="reviews" class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Avis des clients</h2>

        <!-- Formulaire d'avis -->
        @include('products.partials._review_form')

        <!-- Liste des avis -->
        <div class="mt-8 space-y-6">
            @forelse($reviews as $review)
                @include('products.partials._review_card', ['review' => $review])
            @empty
                <p class="text-gray-500">Soyez le premier à laisser un avis pour ce produit !</p>
            @endforelse
        </div>

        <!-- Pagination des avis -->
        @if($reviews->hasPages())
            <div class="mt-6">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Produits similaires -->
@if($relatedProducts->isNotEmpty())
<div class="mt-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Vous pourriez aussi aimer</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($relatedProducts as $relatedProduct)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <a href="{{ route('products.show', $relatedProduct) }}" class="block">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        @if($relatedProduct->image)
                            <img src="{{ asset('storage/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-gray-400">Aucune image disponible</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $relatedProduct->name }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $relatedProduct->brand }}</p>
                        <div class="mt-2 flex justify-between items-center">
                            <span class="text-lg font-bold text-indigo-600">{{ number_format($relatedProduct->price, 2, ',', ' ') }} €</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Gestion des onglets
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabId = button.getAttribute('data-tab');
                
                // Mise à jour des boutons d'onglet
                tabButtons.forEach(btn => {
                    btn.classList.remove('border-indigo-500', 'text-indigo-600');
                    btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                });
                
                button.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
                button.classList.add('border-indigo-500', 'text-indigo-600');
                
                // Affichage du contenu de l'onglet
                tabContents.forEach(content => content.classList.add('hidden'));
                document.getElementById(tabId).classList.remove('hidden');
            });
        });

        // Gestion de la sélection de taille
        const sizeButtons = document.querySelectorAll('.size-selector');
        const selectedSizeInput = document.getElementById('selectedSize');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const selectionError = document.getElementById('selectionError');
        
        sizeButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Retirer la classe active de tous les boutons
                sizeButtons.forEach(btn => {
                    btn.classList.remove('bg-indigo-50', 'border-indigo-500', 'text-indigo-700');
                    btn.classList.add('border-gray-300', 'text-gray-700', 'hover:bg-gray-50');
                });
                
                // Ajouter la classe active au bouton cliqué
                button.classList.remove('border-gray-300', 'text-gray-700', 'hover:bg-gray-50');
                button.classList.add('bg-indigo-50', 'border-indigo-500', 'text-indigo-700');
                
                // Mettre à jour la valeur sélectionnée
                selectedSizeInput.value = button.getAttribute('data-size');
                
                // Activer le bouton d'ajout au panier
                if (addToCartBtn) {
                    addToCartBtn.disabled = false;
                }
                
                // Cacher le message d'erreur
                if (selectionError) {
                    selectionError.classList.add('hidden');
                }
            });
        });
        
        // Gestion de la sélection de couleur
        const colorButtons = document.querySelectorAll('.color-selector');
        const selectedColorInput = document.getElementById('selectedColor');
        
        colorButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Retirer la bordure de tous les boutons
                colorButtons.forEach(btn => {
                    btn.classList.remove('ring-2', 'ring-offset-2', 'ring-indigo-500');
                });
                
                // Ajouter la bordure au bouton cliqué
                button.classList.add('ring-2', 'ring-offset-2', 'ring-indigo-500');
                
                // Mettre à jour la valeur sélectionnée
                selectedColorInput.value = button.getAttribute('data-color');
            });
        });
        
        // Gestion des boutons de quantité
        const quantityInput = document.querySelector('input[name="quantity"]');
        const quantityButtons = document.querySelectorAll('.quantity-btn');
        
        quantityButtons.forEach(button => {
            button.addEventListener('click', () => {
                const action = button.getAttribute('data-action');
                let value = parseInt(quantityInput.value);
                const max = parseInt(quantityInput.getAttribute('max'));
                
                if (action === 'increase' && value < max) {
                    value++;
                } else if (action === 'decrease' && value > 1) {
                    value--;
                }
                
                quantityInput.value = value;
            });
        });
        
        // Validation du formulaire
        const form = document.querySelector('form[action*="cart/add"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (selectedSizeInput && !selectedSizeInput.value) {
                    e.preventDefault();
                    selectionError.classList.remove('hidden');
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }
            });
        }
    });
</script>
@endpush

@endsection
