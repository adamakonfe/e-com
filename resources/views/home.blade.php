@extends('layouts.app')

@section('title', 'Accueil - ' . config('app.name'))
@section('meta_description', 'Découvrez DamsoShop, votre boutique en ligne de confiance pour des produits de qualité.')

@section('content')
    <div class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 min-h-screen">
        <!-- Hero Section -->
        <div class="relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center">
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6">
                        Bienvenue chez 
                        <span class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            DamsoShop
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Votre boutique en ligne de confiance pour des produits de qualité
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('products.index') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold px-8 py-4 rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg">
                            Découvrir nos produits
                        </a>
                        <a href="#features" class="border-2 border-indigo-600 text-indigo-600 font-semibold px-8 py-4 rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-200">
                            En savoir plus
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features Section -->
        <div id="features" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Pourquoi choisir DamsoShop ?</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Nous nous engageons à vous offrir la meilleure expérience d'achat en ligne</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center p-6 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Qualité garantie</h3>
                        <p class="text-gray-600">Tous nos produits sont sélectionnés avec soin et bénéficient d'une garantie qualité.</p>
                    </div>
                    
                    <div class="text-center p-6 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Livraison rapide</h3>
                        <p class="text-gray-600">Livraison gratuite et rapide partout en France métropolitaine sous 48h.</p>
                    </div>
                    
                    <div class="text-center p-6 rounded-xl bg-gradient-to-br from-purple-50 to-pink-50">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Support 24/7</h3>
                        <p class="text-gray-600">Notre équipe de support client est disponible 24h/24 pour vous accompagner.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Products -->
        <div class="py-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Produits à la une</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach ($featuredProducts as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="h-48 bg-gray-200 flex items-center justify-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="text-gray-400">Aucune image disponible</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-1 text-sm text-gray-600">{{ $product->brand }}</p>
                                <div class="mt-2 flex justify-between items-center">
                                    <span class="text-lg font-bold text-indigo-600">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- New Arrivals -->
        <div class="py-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Nouveautés</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach ($newArrivals as $product)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <div class="h-48 bg-gray-200 flex items-center justify-center">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                @else
                                    <span class="text-gray-400">Aucune image disponible</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-1 text-sm text-gray-600">{{ $product->brand }}</p>
                                <div class="mt-2 flex justify-between items-center">
                                    <span class="text-lg font-bold text-indigo-600">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
@endsection
