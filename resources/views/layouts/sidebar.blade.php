<div class="p-6">
    <!-- Logo/Brand -->
    <div class="mb-8 text-center">
        <div class="w-12 h-12 bg-gradient-to-r from-gray-700 to-gray-800 rounded-xl mx-auto mb-3 flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M8 11v6h8v-6M8 11H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-2"></path>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-white">DamsoShop</h2>
    </div>

    <!-- Navigation Menu -->
    <nav class="space-y-2">
        <!-- Accueil -->
        <a href="{{ route('home') }}" class="flex items-center px-4 py-2 text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200 {{ request()->routeIs('home') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Accueil
        </a>

        <!-- Produits -->
        <a href="{{ route('products.index') }}" class="flex items-center px-4 py-2 text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200 {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            Produits
        </a>

        @auth
            <!-- Panier -->
            <a href="{{ route('cart.index') }}" class="flex items-center px-4 py-2 text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200 {{ request()->routeIs('cart.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m0 0h8m-8 0a2 2 0 100 4 2 2 0 000-4zm8 0a2 2 0 100 4 2 2 0 000-4z"></path>
                </svg>
                Panier
                <x-cart-count />
            </a>

            <!-- Commandes -->
            <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-2 text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200 {{ request()->routeIs('orders.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Mes commandes
            </a>

            <!-- Wishlist -->
            <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-2 text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200 {{ request()->routeIs('wishlist.*') ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white shadow-lg' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
                Favoris
            </a>
        @endauth
    </nav>

    @auth
        <!-- User Section -->
        <div class="mt-8 pt-4 border-t border-slate-600">
            <div class="flex items-center px-4 py-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                    <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-300">{{ auth()->user()->email }}</p>
                </div>
            </div>
            
            <div class="mt-2 space-y-1">
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Mon profil
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    @else
        <!-- Guest Section -->
        <div class="mt-8 pt-4 border-t border-slate-600 space-y-2">
            <a href="{{ route('login') }}" class="flex items-center px-4 py-2 text-sm text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200">
                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Connexion
            </a>
            
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="flex items-center px-4 py-2 text-sm text-gray-300 rounded-lg hover:bg-slate-700 hover:text-white transition-all duration-200">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Inscription
                </a>
            @endif
        </div>
    @endauth
</div>