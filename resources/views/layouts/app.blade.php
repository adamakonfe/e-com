<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="@yield('meta_description', 'E-Boutique Pro - Votre boutique en ligne de confiance pour des produits de qualité')">
        <meta name="keywords" content="@yield('meta_keywords', 'boutique, e-commerce, produits, qualité, livraison')">
        <meta name="author" content="E-Boutique Pro">
        
        <!-- Open Graph -->
        <meta property="og:title" content="@yield('og_title', config('app.name'))">
        <meta property="og:description" content="@yield('og_description', 'Découvrez notre sélection de produits de qualité')">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">
        
        <title>@yield('title', config('app.name') . ' - Commerce en ligne professionnel')</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-gradient-to-b from-slate-900 to-slate-800 shadow-lg min-h-screen">
                @include('layouts.sidebar')
            </aside>
            
            <!-- Main Content -->
            <div class="flex-1 flex flex-col">
                <!-- Page Content -->
                <main class="flex-1">
                    @yield('content')
                </main>
                
                <!-- Footer -->
                @include('layouts.footer')
            </div>
        </div>
    </body>
</html>
