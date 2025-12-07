<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteName ?? 'Senrecolte') . ' - Produits Agricoles Locaux')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-neutral-50">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50 border-b border-neutral-200">
        <nav class="container mx-auto px-4">
            <!-- Desktop Header -->
            <div class="hidden md:flex items-center justify-between py-3 md:py-4 gap-2 lg:gap-4">
                <!-- Logo -->
                <a href="{{ route('public.home') }}" class="flex items-center space-x-1.5 md:space-x-2 group flex-shrink-0">
                    @if($logo)
                        <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-9 md:h-10 lg:h-12 w-auto object-contain">
                    @else
                        <div class="w-9 h-9 md:w-10 md:h-10 lg:w-12 lg:h-12 bg-primary-600 rounded-lg flex items-center justify-center transform group-hover:scale-110 transition-transform duration-300 flex-shrink-0">
                            <span class="text-white font-bold text-base md:text-lg lg:text-xl">S</span>
                        </div>
                    @endif
                    <div class="flex flex-col min-w-0">
                        <span class="text-sm md:text-base lg:text-lg font-bold text-neutral-900 leading-tight truncate">{{ $siteName }}</span>
                    </div>
                </a>
                
                <!-- Navigation Links - Centré -->
                <div class="flex items-center space-x-0.5 md:space-x-1 lg:space-x-2 xl:space-x-3 flex-shrink-0 mx-1 md:mx-2 lg:mx-4 xl:mx-6">
                    <a href="{{ route('public.home') }}" class="text-neutral-700 hover:text-primary-600 font-medium text-xs md:text-sm lg:text-base transition-all duration-200 px-1.5 md:px-2 lg:px-3 py-1.5 md:py-2 rounded-lg hover:bg-primary-50 whitespace-nowrap {{ request()->routeIs('public.home') ? 'text-primary-600 bg-primary-50' : '' }}">
                        Accueil
                    </a>
                    <a href="{{ route('public.products.index') }}" class="text-neutral-700 hover:text-primary-600 font-medium text-xs md:text-sm lg:text-base transition-all duration-200 px-1.5 md:px-2 lg:px-3 py-1.5 md:py-2 rounded-lg hover:bg-primary-50 whitespace-nowrap {{ request()->routeIs('public.products.*') ? 'text-primary-600 bg-primary-50' : '' }}">
                        Produits
                    </a>
                    @guest
                        <a href="{{ route('public.producers') }}" class="text-neutral-700 hover:text-primary-600 font-medium text-xs md:text-sm lg:text-base transition-all duration-200 px-1.5 md:px-2 lg:px-3 py-1.5 md:py-2 rounded-lg hover:bg-primary-50 whitespace-nowrap {{ request()->routeIs('public.producers') ? 'text-primary-600 bg-primary-50' : '' }}">
                            Producteurs
                        </a>
                    @endguest
                    <a href="{{ route('public.about') }}" class="text-neutral-700 hover:text-primary-600 font-medium text-xs md:text-sm lg:text-base transition-all duration-200 px-1.5 md:px-2 lg:px-3 py-1.5 md:py-2 rounded-lg hover:bg-primary-50 whitespace-nowrap {{ request()->routeIs('public.about') ? 'text-primary-600 bg-primary-50' : '' }}">
                        À propos
                    </a>
                    <a href="{{ route('public.contact') }}" class="text-neutral-700 hover:text-primary-600 font-medium text-xs md:text-sm lg:text-base transition-all duration-200 px-1.5 md:px-2 lg:px-3 py-1.5 md:py-2 rounded-lg hover:bg-primary-50 whitespace-nowrap {{ request()->routeIs('public.contact') ? 'text-primary-600 bg-primary-50' : '' }}">
                        Contact
                    </a>
                </div>
                
                <!-- Search Bar - Centré avec plus d'espace -->
                <div class="flex-1 max-w-[180px] md:max-w-xs lg:max-w-md xl:max-w-lg mx-1 md:mx-2 lg:mx-4 xl:mx-6 min-w-0">
                    <form action="{{ route('public.products.index') }}" method="GET" class="flex gap-1 md:gap-2">
                        <input 
                            type="text" 
                            name="search"
                            placeholder="Rechercher..." 
                            value="{{ request('search') }}"
                            class="flex-1 px-2 md:px-3 lg:px-4 xl:px-5 py-1.5 md:py-2 lg:py-2.5 rounded-full border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 text-xs md:text-sm lg:text-base"
                        >
                        <button type="submit" class="w-8 h-8 md:w-9 md:h-9 lg:w-10 lg:h-10 xl:w-12 xl:h-12 bg-primary-600 rounded-full flex items-center justify-center hover:bg-primary-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 flex-shrink-0">
                            <svg class="w-4 h-4 md:w-5 md:h-5 lg:w-6 lg:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                
                <!-- Right Side Actions - Bien espacées -->
                <div class="flex items-center space-x-1 md:space-x-2 lg:space-x-3 xl:space-x-4 flex-shrink-0 ml-1 md:ml-2 lg:ml-4">
                    <div class="h-8 w-px bg-neutral-300 hidden xl:block"></div>
                    
                    <!-- User Menu -->
                    @auth
                        <div class="relative group">
                            <a href="#" class="p-1.5 md:p-2 text-neutral-700 hover:text-primary-600 transition-colors duration-200 rounded-lg hover:bg-neutral-50">
                                <svg class="w-4 h-4 md:w-5 md:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </a>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 border border-neutral-100">
                                <div class="py-2">
                                    <a href="{{ route('public.account.index') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mon compte</a>
                                    @if(auth()->user()->isCustomer())
                                        <a href="{{ route('public.customer.dashboard') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mon espace</a>
                                        <a href="{{ route('public.customer.orders') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mes commandes</a>
                                    @elseif(auth()->user()->isProducer())
                                        <a href="{{ route('public.producer.dashboard') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mon espace</a>
                                        <a href="{{ route('public.producer.products') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mes produits</a>
                                        <a href="{{ route('public.producer.orders') }}" class="block px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50">Mes commandes</a>
                                    @endif
                                    <form method="POST" action="{{ route('public.logout') }}" class="border-t border-neutral-200 mt-2">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Déconnexion</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('public.login') }}" class="p-1.5 md:p-2 text-neutral-700 hover:text-primary-600 transition-colors duration-200 rounded-lg hover:bg-neutral-50">
                            <svg class="w-4 h-4 md:w-5 md:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </a>
                    @endauth
                    
                    <!-- Favoris -->
                    <a href="{{ route('public.favorites.index') }}" class="relative p-1.5 md:p-2 lg:p-2.5 text-neutral-700 hover:text-primary-600 transition-colors duration-200 rounded-lg hover:bg-neutral-50 {{ request()->routeIs('public.favorites.*') ? 'text-primary-600 bg-primary-50' : '' }}" wire:ignore>
                        <svg class="w-4 h-4 md:w-5 md:h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        @php
                            $favoritesCount = count(session('favorites', []));
                        @endphp
                        @if($favoritesCount > 0)
                            <span id="favorites-count-desktop" class="absolute -top-1 -right-1 bg-primary-600 text-white text-[10px] md:text-xs font-bold rounded-full w-4 h-4 md:w-5 md:h-5 flex items-center justify-center shadow-lg">{{ $favoritesCount }}</span>
                        @else
                            <span id="favorites-count-desktop" class="absolute -top-1 -right-1 bg-primary-600 text-white text-[10px] md:text-xs font-bold rounded-full w-4 h-4 md:w-5 md:h-5 flex items-center justify-center shadow-lg hidden">0</span>
                        @endif
                    </a>
                    
                    <!-- Cart -->
                    <a href="{{ route('public.cart') }}" class="relative bg-primary-600 text-white px-2 md:px-2.5 lg:px-3 xl:px-4 py-1.5 md:py-2 lg:py-2.5 rounded-full flex items-center gap-1 md:gap-1.5 lg:gap-2 hover:bg-primary-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 text-[10px] md:text-xs lg:text-sm xl:text-base font-medium" wire:ignore>
                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4 lg:w-5 lg:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span id="cart-count" class="font-semibold whitespace-nowrap hidden xl:inline">{{ count(session('cart', [])) }} élément{{ count(session('cart', [])) > 1 ? 's' : '' }}</span>
                        <span id="cart-total" class="font-bold whitespace-nowrap hidden 2xl:inline">
                            @php
                                $total = 0;
                                foreach(session('cart', []) as $item) {
                                    $product = \App\Models\Product::find($item['product_id']);
                                    if ($product) {
                                        $total += $product->price * $item['quantity'];
                                    }
                                }
                            @endphp
                            {{ number_format($total, 0, ',', ' ') }} CFA
                        </span>
                    </a>
                    
                    <!-- Help Button -->
                    <a href="{{ route('public.contact') }}" class="bg-primary-600 text-white px-2 md:px-2.5 lg:px-3 xl:px-4 py-1.5 md:py-2 lg:py-2.5 rounded-lg text-[10px] md:text-xs lg:text-sm xl:text-base font-medium hover:bg-primary-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 whitespace-nowrap hidden xl:inline-block">
                        Besoin d'aide ?
                    </a>
                </div>
            </div>
            
            <!-- Mobile Header - Menu hamburger -->
            <div class="md:hidden py-2.5 sm:py-3">
                <div class="flex items-center justify-between gap-2 sm:gap-3">
                    <!-- Logo -->
                    <a href="{{ route('public.home') }}" class="flex items-center space-x-1.5 sm:space-x-2 flex-shrink-0 min-w-0">
                        @if($logo)
                            <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 sm:h-12 w-auto object-contain flex-shrink-0">
                        @else
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-white font-bold text-lg sm:text-xl">S</span>
                            </div>
                        @endif
                        <span class="text-base sm:text-lg font-bold text-neutral-900 truncate">{{ $siteName }}</span>
                    </a>
                    
                    <!-- Mobile Actions -->
                    <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
                        <!-- Search Button -->
                        <button id="mobile-search-toggle" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-neutral-300 flex items-center justify-center hover:bg-neutral-50 transition-colors duration-200 flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Cart -->
                        <a href="{{ route('public.cart') }}" class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-neutral-300 flex items-center justify-center hover:bg-neutral-50 transition-colors duration-200 bg-white flex-shrink-0" wire:ignore>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            @if(count(session('cart', [])) > 0)
                                <span id="cart-count-mobile" class="absolute -top-1 -right-1 bg-primary-600 text-white text-[10px] sm:text-xs font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center shadow-lg">{{ count(session('cart', [])) }}</span>
                            @else
                                <span id="cart-count-mobile" class="absolute -top-1 -right-1 bg-primary-600 text-white text-[10px] sm:text-xs font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center shadow-lg hidden">0</span>
                            @endif
                        </a>
                        
                        <!-- Help Button - Masqué sur très petits écrans -->
                        <a href="{{ route('public.contact') }}" class="hidden xs:inline-block bg-primary-600 text-white px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium hover:bg-primary-700 transition-colors duration-200 whitespace-nowrap">
                            <span class="hidden sm:inline">Besoin d'aide ?</span>
                            <span class="sm:hidden">Aide</span>
                        </a>
                        
                        <!-- Menu Button -->
                        <button id="mobile-menu-button" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full border border-neutral-300 flex items-center justify-center hover:bg-neutral-50 transition-colors duration-200 flex-shrink-0" aria-label="Menu">
                            <svg id="menu-icon" class="w-4 h-4 sm:w-5 sm:h-5 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <!-- Mobile Search Bar (hidden by default) -->
                <div id="mobile-search" class="hidden mb-2 sm:mb-3">
                    <form action="{{ route('public.products.index') }}" method="GET" class="flex gap-2">
                        <input 
                            type="text" 
                            name="search"
                            placeholder="Rechercher..." 
                            value="{{ request('search') }}"
                            class="flex-1 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm sm:text-base"
                        >
                        <button type="submit" class="w-10 h-10 sm:w-12 sm:h-12 bg-primary-600 rounded-full flex items-center justify-center hover:bg-primary-700 transition-colors duration-200 flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Mobile Sidebar -->
    <div id="mobile-sidebar" class="fixed inset-0 z-50 hidden">
        <!-- Overlay -->
        <div id="sidebar-overlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity duration-300"></div>
        
        <!-- Sidebar Content -->
        <div class="absolute left-0 top-0 bottom-0 w-80 bg-white shadow-2xl transform -translate-x-full transition-transform duration-300 overflow-y-auto">
            <div class="p-4">
                <!-- Close Button -->
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-neutral-900">Menu</h2>
                    <button id="sidebar-close" class="w-10 h-10 rounded-full border border-neutral-300 flex items-center justify-center hover:bg-neutral-50 transition-colors duration-200">
                        <svg class="w-5 h-5 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <!-- Search Bar -->
                <div class="mb-6">
                    <form action="{{ route('public.products.index') }}" method="GET" class="flex gap-2">
                        <input 
                            type="text" 
                            name="search"
                            placeholder="Rechercher dans le catalogue" 
                            value="{{ request('search') }}"
                            class="flex-1 px-4 py-2.5 rounded-lg border border-neutral-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        >
                        <button type="submit" class="w-12 h-12 bg-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-700 transition-colors duration-200">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
                
                <!-- Tabs -->
                <div class="flex border-b border-neutral-200 mb-4">
                    <button id="tab-categories" class="flex-1 py-3 text-center font-semibold text-neutral-900 border-b-2 border-primary-600 transition-colors duration-200">
                        CATÉGORIES
                    </button>
                    <button id="tab-menu" class="flex-1 py-3 text-center font-medium text-neutral-500 hover:text-neutral-900 transition-colors duration-200">
                        MENU
                    </button>
                </div>
                
                <!-- Categories Tab Content -->
                <div id="categories-content" class="space-y-2">
                    @php
                        $categories = \App\Models\Category::where('is_active', true)->get();
                    @endphp
                    @foreach($categories as $category)
                        <a href="{{ route('public.products.index', ['categoryFilter' => $category->id]) }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                            <div class="w-6 h-6 text-primary-600 flex-shrink-0">
                                {!! \App\Helpers\CategoryIconHelper::getIcon($category->name) !!}
                            </div>
                            <span>{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
                
                <!-- Menu Tab Content -->
                <div id="menu-content" class="hidden space-y-2">
                    <a href="{{ route('public.home') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Accueil</span>
                    </a>
                    <a href="{{ route('public.products.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                        <span>Produits</span>
                    </a>
                    @guest
                        <a href="{{ route('public.producers') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>Producteurs</span>
                        </a>
                    @endguest
                    <a href="{{ route('public.about') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>À propos</span>
                    </a>
                    <a href="{{ route('public.contact') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span>Contact</span>
                    </a>
                    <a href="{{ route('public.cart') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>Panier</span>
                        <span id="cart-count-sidebar" class="ml-auto bg-primary-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">{{ count(session('cart', [])) }}</span>
                    </a>
                    <a href="{{ route('public.favorites.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span>Favoris</span>
                        @php
                            $favoritesCount = count(session('favorites', []));
                        @endphp
                        @if($favoritesCount > 0)
                            <span id="favorites-count-sidebar" class="ml-auto bg-primary-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">{{ $favoritesCount }}</span>
                        @else
                            <span id="favorites-count-sidebar" class="ml-auto bg-primary-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center hidden">0</span>
                        @endif
                    </a>
                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('public.customer.dashboard') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Mon espace</span>
                            </a>
                        @elseif(auth()->user()->isProducer())
                            <a href="{{ route('public.producer.dashboard') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span>Mon espace</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('public.login') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg hover:bg-neutral-50 transition-colors duration-200 text-neutral-700 hover:text-primary-600 font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span>Connexion / Inscription</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Bottom Navigation Bar (Mobile) -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-neutral-200 shadow-lg z-40 md:hidden safe-bottom">
        <div class="flex items-center justify-around h-14 sm:h-16">
            <!-- Boutique -->
            <a href="{{ route('public.home') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] {{ request()->routeIs('public.home') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="text-[10px] xs:text-xs font-medium">Boutique</span>
            </a>
            
            @auth
                @if(auth()->user()->isProducer())
                    <!-- Mes produits (Producteur) -->
                    <a href="{{ route('public.producer.products') }}" class="flex flex-col items-center justify-center flex-1 h-full {{ request()->routeIs('public.producer.products') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <span class="text-xs font-medium">Mes produits</span>
                    </a>
                @else
                    <!-- Filtres (Client) -->
                    <button id="mobile-filters-toggle" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] text-neutral-600 transition-colors duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        <span class="text-[10px] xs:text-xs font-medium">Filtres</span>
                    </button>
                @endif
            @else
                <!-- Filtres (Non connecté) -->
                <button id="mobile-filters-toggle" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] text-neutral-600 transition-colors duration-200">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <span class="text-[10px] xs:text-xs font-medium">Filtres</span>
                </button>
            @endauth
            
            <!-- Mes favoris -->
            <a href="{{ route('public.favorites.index') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] relative {{ request()->routeIs('public.favorites.*') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
                <span class="text-[10px] xs:text-xs font-medium">Mes favoris</span>
                @php
                    $favoritesCount = count(session('favorites', []));
                @endphp
                @if($favoritesCount > 0)
                    <span id="favorites-count-bottom" class="absolute top-0.5 sm:top-1 right-1/4 bg-primary-600 text-white text-[10px] xs:text-xs font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center">{{ $favoritesCount }}</span>
                @else
                    <span id="favorites-count-bottom" class="absolute top-0.5 sm:top-1 right-1/4 bg-primary-600 text-white text-[10px] xs:text-xs font-bold rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center hidden">0</span>
                @endif
            </a>
            
            @auth
                <!-- Mes commandes -->
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('public.customer.orders') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] {{ request()->routeIs('public.customer.orders') || request()->routeIs('public.customer.order.*') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span class="text-[10px] xs:text-xs font-medium">Mes commandes</span>
                    </a>
                @elseif(auth()->user()->isProducer())
                    <a href="{{ route('public.producer.orders') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] {{ request()->routeIs('public.producer.orders') || request()->routeIs('public.producer.order.*') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span class="text-[10px] xs:text-xs font-medium">Mes commandes</span>
                    </a>
                @endif
            @endauth
            
            <!-- Mon compte -->
            @auth
                <a href="{{ route('public.account.index') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] {{ request()->routeIs('public.account.*') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
            @else
                <a href="{{ route('public.login') }}" class="flex flex-col items-center justify-center flex-1 h-full min-h-[44px] {{ request()->routeIs('public.login') || request()->routeIs('public.register') ? 'text-primary-600' : 'text-neutral-600' }} transition-colors duration-200">
            @endauth
                <svg class="w-5 h-5 sm:w-6 sm:h-6 mb-0.5 sm:mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="text-[10px] xs:text-xs font-medium">Mon compte</span>
            </a>
        </div>
    </nav>
    
    <!-- Padding bottom for mobile navigation -->
    <div class="md:hidden h-14 sm:h-16"></div>

    <!-- Footer -->
    <footer class="bg-neutral-900 text-white mt-20">
        <div class="container mx-auto px-4 py-8 sm:py-10 md:py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 md:gap-10">
                <!-- Logo et Description -->
                <div class="lg:col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        @if($logo)
                            <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain">
                        @else
                            <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold text-xl">S</span>
                            </div>
                        @endif
                        <h3 class="text-xl font-display font-bold">{{ $siteName }}</h3>
                    </div>
                    <p class="text-neutral-300 leading-relaxed mb-4">{{ $siteDescription ?: 'Plateforme de vente de produits agricoles locaux du Sénégal.' }}</p>
                </div>

                <!-- Liens rapides -->
                <div>
                    <h4 class="font-bold mb-4 text-base">Liens rapides</h4>
                    <ul class="space-y-3 text-neutral-300">
                        <li>
                            <a href="{{ route('public.home') }}" class="hover:text-primary-400 transition-colors duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                </svg>
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.products.index') }}" class="hover:text-primary-400 transition-colors duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                                </svg>
                                Produits
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.about') }}" class="hover:text-primary-400 transition-colors duration-200 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                À propos
                            </a>
                        </li>
                        @guest
                            <li>
                                <a href="{{ route('public.producers') }}" class="hover:text-primary-400 transition-colors duration-200 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Devenir producteur
                                </a>
                            </li>
                        @endguest
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold mb-4 text-base">Contact</h4>
                    <div class="space-y-3 text-neutral-300">
                        <a href="mailto:{{ $contactEmail ?? 'contact@senrecolte.com' }}" class="flex items-center gap-3 hover:text-primary-400 transition-colors duration-200 group">
                            <div class="w-10 h-10 bg-primary-600/20 rounded-lg flex items-center justify-center group-hover:bg-primary-600 transition-colors duration-200">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="text-sm">{{ $contactEmail ?? 'contact@senrecolte.com' }}</span>
                        </a>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-600/20 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <span class="text-sm">{{ $contactPhone ?? '+221 [numéro]' }}</span>
                        </div>
                        <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $contactPhone ?? '221XXXXXXXXX') }}" target="_blank" class="flex items-center gap-3 hover:text-primary-400 transition-colors duration-200 group">
                            <div class="w-10 h-10 bg-green-600/20 rounded-lg flex items-center justify-center group-hover:bg-green-600 transition-colors duration-200">
                                <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </div>
                            <span class="text-sm">WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Newsletter / Info -->
                <div>
                    <h4 class="font-bold mb-4 text-base">Informations</h4>
                    <p class="text-neutral-300 text-sm leading-relaxed mb-4">
                        Rejoignez-nous pour découvrir les meilleurs produits agricoles locaux du Sénégal.
                    </p>
                    <a href="{{ route('public.contact') }}" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2.5 rounded-lg transition-all duration-200 text-sm font-medium">
                        <span>Nous contacter</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-neutral-700 mt-16 md:mt-24 pt-12 text-center">
                <p class="text-sm text-neutral-400">&copy; {{ date('Y') }} {{ $siteName }}. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script>
        // Mobile Sidebar Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const sidebarClose = document.getElementById('sidebar-close');
        const sidebarContent = mobileSidebar?.querySelector('.absolute.left-0');

        function openSidebar() {
            if (mobileSidebar) {
                mobileSidebar.classList.remove('hidden');
                setTimeout(() => {
                    sidebarContent?.classList.remove('-translate-x-full');
                }, 10);
                document.body.style.overflow = 'hidden';
            }
        }

        function closeSidebar() {
            if (mobileSidebar && sidebarContent) {
                sidebarContent.classList.add('-translate-x-full');
                setTimeout(() => {
                    mobileSidebar.classList.add('hidden');
                }, 300);
                document.body.style.overflow = '';
            }
        }

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', openSidebar);
        }

        if (sidebarClose) {
            sidebarClose.addEventListener('click', closeSidebar);
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebar);
        }

        // Tab Switching
        const tabCategories = document.getElementById('tab-categories');
        const tabMenu = document.getElementById('tab-menu');
        const categoriesContent = document.getElementById('categories-content');
        const menuContent = document.getElementById('menu-content');

        if (tabCategories && tabMenu) {
            tabCategories.addEventListener('click', () => {
                tabCategories.classList.add('border-b-2', 'border-primary-600', 'text-neutral-900', 'font-semibold');
                tabCategories.classList.remove('text-neutral-500', 'font-medium');
                tabMenu.classList.remove('border-b-2', 'border-primary-600', 'text-neutral-900', 'font-semibold');
                tabMenu.classList.add('text-neutral-500', 'font-medium');
                categoriesContent?.classList.remove('hidden');
                menuContent?.classList.add('hidden');
            });

            tabMenu.addEventListener('click', () => {
                tabMenu.classList.add('border-b-2', 'border-primary-600', 'text-neutral-900', 'font-semibold');
                tabMenu.classList.remove('text-neutral-500', 'font-medium');
                tabCategories.classList.remove('border-b-2', 'border-primary-600', 'text-neutral-900', 'font-semibold');
                tabCategories.classList.add('text-neutral-500', 'font-medium');
                menuContent?.classList.remove('hidden');
                categoriesContent?.classList.add('hidden');
            });
        }

        // Mobile Search Toggle
        const mobileSearchToggle = document.getElementById('mobile-search-toggle');
        const mobileSearch = document.getElementById('mobile-search');

        if (mobileSearchToggle && mobileSearch) {
            mobileSearchToggle.addEventListener('click', () => {
                mobileSearch.classList.toggle('hidden');
            });
        }
        
        // Mobile Filters Toggle
        const mobileFiltersToggle = document.getElementById('mobile-filters-toggle');
        const mobileFiltersPanel = document.getElementById('mobile-filters-panel');
        const mobileFiltersOverlay = document.getElementById('mobile-filters-overlay');
        const mobileFiltersClose = document.getElementById('mobile-filters-close');
        const mobileFiltersContent = mobileFiltersPanel?.querySelector('.absolute.bottom-0');

        function openFilters() {
            if (mobileFiltersPanel && mobileFiltersContent) {
                mobileFiltersPanel.classList.remove('hidden');
                setTimeout(() => {
                    mobileFiltersContent.classList.remove('translate-y-full');
                }, 10);
                document.body.style.overflow = 'hidden';
            }
        }

        function closeFilters() {
            if (mobileFiltersPanel && mobileFiltersContent) {
                mobileFiltersContent.classList.add('translate-y-full');
                setTimeout(() => {
                    mobileFiltersPanel.classList.add('hidden');
                }, 300);
                document.body.style.overflow = '';
            }
        }

        if (mobileFiltersToggle) {
            mobileFiltersToggle.addEventListener('click', openFilters);
        }

        if (mobileFiltersClose) {
            mobileFiltersClose.addEventListener('click', closeFilters);
        }

        if (mobileFiltersOverlay) {
            mobileFiltersOverlay.addEventListener('click', closeFilters);
        }

        // Update cart count
        function updateCartCount() {
            fetch('{{ route("public.cart.count") }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                const count = data.count || 0;
                const countEl = document.getElementById('cart-count');
                const countMobileEl = document.getElementById('cart-count-mobile');
                const countSidebarEl = document.getElementById('cart-count-sidebar');
                
                // Desktop cart count
                if (countEl) {
                    const text = count + ' élément' + (count > 1 ? 's' : '');
                    countEl.textContent = text;
                }
                
                // Mobile cart badge
                if (countMobileEl) {
                    countMobileEl.textContent = count;
                    if (count === 0) {
                        countMobileEl.style.display = 'none';
                    } else {
                        countMobileEl.style.display = 'flex';
                    }
                }
                
                // Sidebar cart badge
                if (countSidebarEl) {
                    countSidebarEl.textContent = count;
                    if (count === 0) {
                        countSidebarEl.style.display = 'none';
                    } else {
                        countSidebarEl.style.display = 'flex';
                    }
                }
                
                // Bottom navigation cart badge
                const countBottomEl = document.getElementById('cart-count-bottom');
                if (countBottomEl) {
                    countBottomEl.textContent = count;
                    if (count === 0) {
                        countBottomEl.style.display = 'none';
                    } else {
                        countBottomEl.style.display = 'flex';
                    }
                }
                
                // Update cart total
                const cartTotalEl = document.getElementById('cart-total');
                if (cartTotalEl && data.total !== undefined) {
                    cartTotalEl.textContent = new Intl.NumberFormat('fr-FR').format(data.total) + ' CFA';
                    cartTotalEl.classList.add('text-xs', 'whitespace-nowrap');
                }
            })
            .catch(() => {
                // En cas d'erreur, utiliser la valeur initiale
                const count = {{ count(session('cart', [])) }};
                const countEl = document.getElementById('cart-count');
                const countMobileEl = document.getElementById('cart-count-mobile');
                const countSidebarEl = document.getElementById('cart-count-sidebar');
                
                if (countEl) {
                    const text = count + ' élément' + (count > 1 ? 's' : '');
                    countEl.textContent = text;
                }
                if (countMobileEl) {
                    countMobileEl.textContent = count;
                    countMobileEl.style.display = count > 0 ? 'flex' : 'none';
                }
                if (countSidebarEl) {
                    countSidebarEl.textContent = count;
                    countSidebarEl.style.display = count > 0 ? 'flex' : 'none';
                }
                const countBottomEl = document.getElementById('cart-count-bottom');
                if (countBottomEl) {
                    countBottomEl.textContent = count;
                    countBottomEl.style.display = count > 0 ? 'flex' : 'none';
                }
            });
        }

        // Listen for Livewire cart updates
        document.addEventListener('livewire:init', () => {
            Livewire.on('cart-updated', () => {
                // Attendre un peu pour que la session soit mise à jour
                setTimeout(() => {
                    updateCartCount();
                    // Add pulse animation to cart button
                    const cartButton = document.querySelector('a[href*="cart"]');
                    if (cartButton) {
                        cartButton.classList.add('cart-button-pulse');
                        setTimeout(() => cartButton.classList.remove('cart-button-pulse'), 500);
                    }
                }, 100);
            });
        });

        // Listen for custom cart updates (fallback)
        window.addEventListener('cart-updated', function() {
            setTimeout(() => {
                updateCartCount();
                const cartButton = document.querySelector('a[href*="cart"]');
                if (cartButton) {
                    cartButton.classList.add('cart-button-pulse');
                    setTimeout(() => cartButton.classList.remove('cart-button-pulse'), 500);
                }
            }, 100);
        });

        // Toggle favorite function
        function toggleFavorite(productId, buttonElement) {
            fetch(`/favoris/${productId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Mettre à jour l'icône
                    const svg = buttonElement.querySelector('svg');
                    if (data.added) {
                        svg.classList.remove('text-neutral-600');
                        svg.classList.add('text-red-500', 'fill-red-500');
                        svg.setAttribute('fill', 'currentColor');
                    } else {
                        svg.classList.remove('text-red-500', 'fill-red-500');
                        svg.classList.add('text-neutral-600');
                        svg.setAttribute('fill', 'none');
                    }
                    
                    // Mettre à jour le compteur de favoris
                    updateFavoritesCount(data.count);
                }
            })
            .catch(error => {
                console.error('Erreur lors de l\'ajout aux favoris:', error);
            });
        }

        // Update favorites count
        function updateFavoritesCount(count) {
            const countBottomEl = document.getElementById('favorites-count-bottom');
            const countSidebarEl = document.getElementById('favorites-count-sidebar');
            const countDesktopEl = document.getElementById('favorites-count-desktop');
            
            if (countBottomEl) {
                countBottomEl.textContent = count;
                if (count === 0) {
                    countBottomEl.classList.add('hidden');
                } else {
                    countBottomEl.classList.remove('hidden');
                }
            }
            
            if (countSidebarEl) {
                countSidebarEl.textContent = count;
                if (count === 0) {
                    countSidebarEl.classList.add('hidden');
                } else {
                    countSidebarEl.classList.remove('hidden');
                }
            }
            
            if (countDesktopEl) {
                countDesktopEl.textContent = count;
                if (count === 0) {
                    countDesktopEl.classList.add('hidden');
                } else {
                    countDesktopEl.classList.remove('hidden');
                }
            }
        }

        // Update on page load only
        updateCartCount();

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>

