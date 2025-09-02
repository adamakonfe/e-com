@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">
                        Tableau de bord
                    </h2>
                    <p>Bienvenue dans votre espace personnel !</p>
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <a href="{{ route('products.index') }}" class="block p-6 bg-indigo-50 rounded-lg hover:bg-indigo-100">
                            <h3 class="font-semibold text-indigo-900">Parcourir les produits</h3>
                            <p class="text-indigo-700 mt-2">Découvrez notre catalogue</p>
                        </a>
                        <a href="{{ route('cart.index') }}" class="block p-6 bg-green-50 rounded-lg hover:bg-green-100">
                            <h3 class="font-semibold text-green-900">Mon panier</h3>
                            <p class="text-green-700 mt-2">Voir mes articles</p>
                        </a>
                        <a href="{{ route('orders.index') }}" class="block p-6 bg-blue-50 rounded-lg hover:bg-blue-100">
                            <h3 class="font-semibold text-blue-900">Mes commandes</h3>
                            <p class="text-blue-700 mt-2">Suivre mes achats</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
