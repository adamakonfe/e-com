@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Finaliser ma commande</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Formulaire de commande -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Informations de livraison</h2>
            
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="first_name" class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', explode(' ', auth()->user()->name)[0] ?? '') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', explode(' ', auth()->user()->name)[1] ?? '') }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                    <input type="text" id="address" name="address" value="{{ old('address', auth()->user()->address) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">Ville</label>
                        <input type="text" id="city" name="city" value="{{ old('city', auth()->user()->city) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-1">Code postal</label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', auth()->user()->postal_code) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label for="country" class="block text-sm font-medium text-gray-700 mb-1">Pays</label>
                    <select id="country" name="country" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="France" {{ old('country', auth()->user()->country) == 'France' ? 'selected' : '' }}>France</option>
                        <option value="Belgique" {{ old('country', auth()->user()->country) == 'Belgique' ? 'selected' : '' }}>Belgique</option>
                        <option value="Suisse" {{ old('country', auth()->user()->country) == 'Suisse' ? 'selected' : '' }}>Suisse</option>
                    </select>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-3">Mode de paiement</h3>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="radio" name="payment_method" value="card" checked class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Carte bancaire</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="payment_method" value="paypal" class="text-indigo-600 focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">PayPal</span>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 text-white py-3 px-6 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Confirmer la commande
                </button>
            </form>
        </div>
        
        <!-- Récapitulatif de commande -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Récapitulatif</h2>
            
            <div class="space-y-4 mb-6">
                @foreach($cartItems as $item)
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0 w-12 h-12">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded">
                            @else
                                <div class="w-full h-full bg-gray-200 rounded"></div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h3>
                            <p class="text-xs text-gray-500">Quantité: {{ $item->quantity }}</p>
                            @if($item->size)
                                <p class="text-xs text-gray-500">Taille: {{ $item->size }}</p>
                            @endif
                            @if($item->color)
                                <p class="text-xs text-gray-500">Couleur: {{ $item->color }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-gray-900">{{ number_format($item->product->price * $item->quantity, 2, ',', ' ') }} €</p>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="border-t border-gray-200 pt-4">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">Sous-total</span>
                    <span class="text-sm text-gray-900">{{ number_format($total, 2, ',', ' ') }} €</span>
                </div>
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">Livraison</span>
                    <span class="text-sm text-gray-900">Gratuite</span>
                </div>
                <div class="flex justify-between items-center text-lg font-semibold">
                    <span>Total</span>
                    <span>{{ number_format($total, 2, ',', ' ') }} €</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection