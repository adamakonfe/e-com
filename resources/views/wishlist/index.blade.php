@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Mes favoris</h1>

    @if($wishlistItems->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($wishlistItems as $item)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <a href="{{ route('products.show', $item->product) }}" class="block">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-gray-400">Aucune image disponible</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $item->product->name }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $item->product->brand }}</p>
                            <div class="mt-2 flex justify-between items-center">
                                <span class="text-lg font-bold text-indigo-600">{{ number_format($item->product->price, 2, ',', ' ') }} €</span>
                            </div>
                        </div>
                    </a>
                    <div class="px-4 pb-4">
                        <form action="{{ route('wishlist.destroy', $item->product) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700">
                                Retirer des favoris
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900">Aucun favori</h3>
            <p class="mt-1 text-gray-500">Ajoutez des produits à vos favoris pour les retrouver facilement.</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Découvrir nos produits
                </a>
            </div>
        </div>
    @endif
</div>
@endsection