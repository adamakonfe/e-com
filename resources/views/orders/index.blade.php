@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Mes commandes</h1>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Commande #{{ $order->id }}</h3>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($order->status === 'en_attente') bg-yellow-100 text-yellow-800
                                @elseif($order->status === 'payée') bg-blue-100 text-blue-800
                                @elseif($order->status === 'expédiée') bg-purple-100 text-purple-800
                                @elseif($order->status === 'livrée') bg-green-100 text-green-800
                                @elseif($order->status === 'annulée') bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="px-6 py-4">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-gray-600">{{ $order->items->count() }} article(s)</span>
                            <span class="text-lg font-bold text-gray-900">{{ number_format($order->total, 2, ',', ' ') }} €</span>
                        </div>
                        
                        <div class="flex space-x-4">
                            <a href="{{ route('orders.show', $order) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm">
                                Voir détails
                            </a>
                            
                            @if(in_array($order->status, ['en_attente', 'payée']))
                                <form action="{{ route('orders.cancel', $order) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm" onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                        Annuler
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900">Aucune commande</h3>
            <p class="mt-1 text-gray-500">Vous n'avez pas encore passé de commande.</p>
            <div class="mt-6">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                    Commencer mes achats
                </a>
            </div>
        </div>
    @endif
</div>
@endsection