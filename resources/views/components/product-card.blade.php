@props(['product'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 ease-in-out">
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="h-48 bg-gray-200 flex items-center justify-center">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <span class="text-gray-400">Aucune image</span>
            @endif
        </div>
        <div class="p-4">
            <h3 class="font-semibold text-lg text-gray-800 truncate">{{ $product->name }}</h3>
            <p class="text-indigo-600 font-medium mt-2">{{ number_format($product->price, 2, ',', ' ') }} €</p>
        </div>
    </a>
</div>
