@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Mon panier</h1>
    
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if($cartItems->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-medium text-gray-900">Articles dans votre panier</h2>
            </div>
            
            <div class="divide-y divide-gray-200">
                @foreach($cartItems as $item)
                    <div class="px-6 py-4 flex items-center space-x-4">
                        <div class="flex-shrink-0 w-16 h-16">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded">
                            @else
                                <div class="w-full h-full bg-gray-200 rounded flex items-center justify-center">
                                    <span class="text-gray-400 text-xs">Pas d'image</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $item->product->brand }}</p>
                            @if($item->size)
                                <p class="text-xs text-gray-500">Taille: {{ $item->size }}</p>
                            @endif
                            @if($item->color)
                                <p class="text-xs text-gray-500">Couleur: {{ $item->color }}</p>
                            @endif
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <button type="button" class="quantity-btn px-2 py-1 text-gray-600 hover:text-gray-800" data-action="decrease">-</button>
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 text-center border rounded">
                                <button type="button" class="quantity-btn px-2 py-1 text-gray-600 hover:text-gray-800" data-action="increase">+</button>
                                <button type="submit" class="ml-2 text-xs bg-blue-600 text-white px-2 py-1 rounded hover:bg-blue-700">Modifier</button>
                            </form>
                        </div>
                        
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ number_format($item->product->price * $item->quantity, 2, ',', ' ') }} €</p>
                            <p class="text-xs text-gray-500">{{ number_format($item->product->price, 2, ',', ' ') }} € / unité</p>
                        </div>
                        
                        <div>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-600">Total ({{ $cartItems->sum('quantity') }} articles)</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($total, 2, ',', ' ') }} €</p>
                    </div>
                </div>
                
                <div class="mt-6 flex space-x-4">
                    <a href="{{ route('products.index') }}" class="flex-1 bg-gray-200 text-gray-800 py-3 px-6 rounded-md text-center hover:bg-gray-300">
                        Continuer mes achats
                    </a>
                    <a href="{{ route('checkout') }}" class="flex-1 bg-indigo-600 text-white py-3 px-6 rounded-md text-center hover:bg-indigo-700">
                        Passer commande
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900">Votre panier est vide</h3>
            <p class="mt-1 text-gray-500">Commencez vos achats dès maintenant !</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Découvrir nos produits
                </a>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityButtons = document.querySelectorAll('.quantity-btn');
    
    quantityButtons.forEach(button => {
        button.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const input = this.closest('form').querySelector('input[name="quantity"]');
            let value = parseInt(input.value);
            const max = parseInt(input.getAttribute('max'));
            
            if (action === 'increase' && value < max) {
                value++;
            } else if (action === 'decrease' && value > 1) {
                value--;
            }
            
            input.value = value;
        });
    });
});
</script>
@endpush
@endsection