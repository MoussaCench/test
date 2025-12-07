@extends('public.layouts.app')

@section('title', 'Mon espace producteur - Senrecolte')

@section('content')
<div class="bg-neutral-50 min-h-screen pb-20 md:pb-8">
    <div class="container mx-auto px-3 md:px-4">
        <!-- En-tête compact mobile -->
        <div class="mb-4 md:mb-8 pt-4 md:pt-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-4">
                <div>
                    <h1 class="text-xl md:text-4xl font-display font-bold text-neutral-900 mb-1 md:mb-2">
                        <span class="hidden md:inline">Bienvenue, </span>{{ auth()->user()->name }} 👋
                    </h1>
                    <p class="text-xs md:text-base text-neutral-600">Gérez vos produits et suivez vos ventes</p>
                </div>
                <a href="{{ route('public.producer.product.create') }}" class="btn btn-primary flex items-center justify-center gap-2 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all text-sm md:text-base py-2 md:py-3">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="hidden md:inline">Nouveau produit</span>
                    <span class="md:hidden">Nouveau</span>
                </a>
            </div>
        </div>

        <!-- Alerte pour les commandes en attente -->
        @if(isset($pendingOrdersCount) && $pendingOrdersCount > 0)
        <div class="mb-4 md:mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-yellow-800">
                        {{ $pendingOrdersCount }} commande(s) en attente de confirmation
                    </h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Vous avez {{ $pendingOrdersCount }} commande(s) qui nécessitent votre attention. Veuillez vérifier les informations des clients et confirmer ou rejeter ces commandes.</p>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('public.producer.orders') }}" class="bg-yellow-400 text-yellow-900 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-yellow-500 transition-colors inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Voir les commandes
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Cartes de statistiques -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-2 xs:gap-2.5 sm:gap-3 md:gap-4 lg:gap-6 mb-4 md:mb-8">
            <!-- Total produits -->
            <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg hover:shadow-lg md:hover:shadow-xl transition-all duration-300 p-3 xs:p-3.5 sm:p-4 md:p-5 lg:p-6 border-l-4 border-primary-600">
                <div class="flex items-center justify-between mb-2 xs:mb-2.5 sm:mb-3 md:mb-4">
                    <div class="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-primary-100 rounded-lg xs:rounded-xl md:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 xs:w-6 xs:h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 lg:w-10 lg:h-10 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] xs:text-xs sm:text-xs md:text-sm font-semibold text-primary-600 bg-primary-50 px-1.5 xs:px-2 md:px-3 py-0.5 xs:py-1 md:py-1.5 rounded-full">Total</span>
                </div>
                <h3 class="text-[11px] xs:text-xs sm:text-sm md:text-base font-medium text-neutral-600 mb-1 xs:mb-1.5 sm:mb-2 md:mb-3">Produits</h3>
                <p class="text-xl xs:text-2xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 leading-none">{{ $products }}</p>
            </div>

            <!-- Produits actifs -->
            <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg hover:shadow-lg md:hover:shadow-xl transition-all duration-300 p-3 xs:p-3.5 sm:p-4 md:p-5 lg:p-6 border-l-4 border-green-600">
                <div class="flex items-center justify-between mb-2 xs:mb-2.5 sm:mb-3 md:mb-4">
                    <div class="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-green-100 rounded-lg xs:rounded-xl md:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 xs:w-6 xs:h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 lg:w-10 lg:h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] xs:text-xs sm:text-xs md:text-sm font-semibold text-green-600 bg-green-50 px-1.5 xs:px-2 md:px-3 py-0.5 xs:py-1 md:py-1.5 rounded-full">Actifs</span>
                </div>
                <h3 class="text-[11px] xs:text-xs sm:text-sm md:text-base font-medium text-neutral-600 mb-1 xs:mb-1.5 sm:mb-2 md:mb-3">En vente</h3>
                <p class="text-xl xs:text-2xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 leading-none">{{ $activeProducts }}</p>
            </div>

            <!-- En attente -->
            <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg hover:shadow-lg md:hover:shadow-xl transition-all duration-300 p-3 xs:p-3.5 sm:p-4 md:p-5 lg:p-6 border-l-4 border-orange-600">
                <div class="flex items-center justify-between mb-2 xs:mb-2.5 sm:mb-3 md:mb-4">
                    <div class="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-orange-100 rounded-lg xs:rounded-xl md:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 xs:w-6 xs:h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 lg:w-10 lg:h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] xs:text-xs sm:text-xs md:text-sm font-semibold text-orange-600 bg-orange-50 px-1.5 xs:px-2 md:px-3 py-0.5 xs:py-1 md:py-1.5 rounded-full">En attente</span>
                </div>
                <h3 class="text-[11px] xs:text-xs sm:text-sm md:text-base font-medium text-neutral-600 mb-1 xs:mb-1.5 sm:mb-2 md:mb-3">Validation</h3>
                <p class="text-xl xs:text-2xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 leading-none">{{ $pendingProducts }}</p>
            </div>

            <!-- Commandes -->
            <div class="bg-white rounded-lg md:rounded-2xl shadow-md md:shadow-lg hover:shadow-lg md:hover:shadow-xl transition-all duration-300 p-3 xs:p-3.5 sm:p-4 md:p-5 lg:p-6 border-l-4 border-blue-600">
                <div class="flex items-center justify-between mb-2 xs:mb-2.5 sm:mb-3 md:mb-4">
                    <div class="w-10 h-10 xs:w-11 xs:h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-blue-100 rounded-lg xs:rounded-xl md:rounded-2xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 xs:w-6 xs:h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 lg:w-10 lg:h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] xs:text-xs sm:text-xs md:text-sm font-semibold text-blue-600 bg-blue-50 px-1.5 xs:px-2 md:px-3 py-0.5 xs:py-1 md:py-1.5 rounded-full">Récentes</span>
                </div>
                <h3 class="text-[11px] xs:text-xs sm:text-sm md:text-base font-medium text-neutral-600 mb-1 xs:mb-1.5 sm:mb-2 md:mb-3">Commandes</h3>
                <p class="text-xl xs:text-2xl sm:text-2xl md:text-3xl lg:text-4xl font-bold text-neutral-900 leading-none">{{ $recentOrders->count() }}</p>
            </div>
        </div>

        <!-- Section Produits en grille 2 colonnes (style image) -->
        <div class="mb-6 md:mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg md:text-2xl font-bold text-neutral-900">Mes produits</h2>
                <a href="{{ route('public.producer.products') }}" class="text-sm md:text-base text-primary-600 hover:text-primary-700 font-medium">
                    Voir tout
                </a>
            </div>
            
            @php
                $myProducts = \App\Models\Product::where('producer_id', auth()->id())
                    ->with('category')
                    ->latest()
                    ->take(6)
                    ->get();
            @endphp

            @if($myProducts->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 xs:gap-2.5 sm:gap-3 md:gap-4 lg:gap-6">
                    @foreach($myProducts as $product)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="relative">
                                <a href="{{ route('public.products.show', $product->slug) }}" class="block">
                                    <div class="relative h-28 xs:h-32 sm:h-36 md:h-44 lg:h-48 bg-neutral-100 overflow-hidden">
                                        @if($product->images && is_array($product->images) && count($product->images) > 0 && !empty($product->images[0]))
                                            <img 
                                                src="{{ $product->images[0] }}" 
                                                alt="{{ $product->name }}"
                                                class="w-full h-full object-cover"
                                                loading="lazy"
                                                onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200\'><svg class=\'w-10 h-10 md:w-16 md:h-16 text-primary-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'></path></svg></div>'"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200">
                                                <svg class="w-10 h-10 md:w-16 md:h-16 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        <!-- Badge Favori (icône cœur) -->
                                        <button 
                                            class="absolute top-2 right-2 w-6 h-6 md:w-8 md:h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white transition-colors duration-200 z-10 favorite-btn"
                                            data-product-id="{{ $product->id }}"
                                            onclick="event.preventDefault(); event.stopPropagation(); toggleFavorite({{ $product->id }}, this);"
                                            aria-label="Ajouter aux favoris"
                                        >
                                            @php
                                                $isFavorite = in_array($product->id, session('favorites', []));
                                            @endphp
                                            <svg class="w-3 h-3 md:w-4 md:h-4 transition-colors duration-200 {{ $isFavorite ? 'text-red-500 fill-red-500' : 'text-neutral-600' }}" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                        </button>
                                        
                                        <!-- Badges statut -->
                                        @if($product->stock <= 0)
                                            <span class="absolute top-2 left-2 bg-neutral-900 text-white text-[10px] md:text-xs font-semibold px-1.5 md:px-2 py-0.5 md:py-1 rounded">
                                                EN RUPTURE
                                            </span>
                                        @elseif($product->status == 'pending' || !$product->is_approved)
                                            <span class="absolute top-2 left-2 bg-orange-600 text-white text-[10px] md:text-xs font-semibold px-1.5 md:px-2 py-0.5 md:py-1 rounded">
                                                EN ATTENTE
                                            </span>
                                        @elseif($product->views > 50)
                                            <span class="absolute top-2 left-2 bg-primary-600 text-white text-[10px] md:text-xs font-semibold px-1.5 md:px-2 py-0.5 md:py-1 rounded">
                                                TOP VENTES
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            </div>
                            
                            <div class="p-2 xs:p-2.5 sm:p-3 md:p-4">
                                <a href="{{ route('public.products.show', $product->slug) }}" class="block">
                                    <h3 class="font-semibold text-[11px] xs:text-xs sm:text-sm md:text-base text-neutral-900 line-clamp-2 mb-1 xs:mb-1.5 sm:mb-2 min-h-[2rem] xs:min-h-[2.25rem] sm:min-h-[2.5rem] md:min-h-0 leading-tight">
                                        {{ $product->name }}
                                    </h3>
                                    
                                    <!-- Prix -->
                                    <div class="mb-1.5 xs:mb-2 sm:mb-2.5 md:mb-3">
                                        <p class="text-xs xs:text-sm sm:text-sm md:text-lg font-bold text-red-600">
                                            {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                        </p>
                                        @if($product->unit)
                                            <p class="text-[9px] xs:text-[10px] sm:text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                        @endif
                                    </div>
                                </a>
                                
                                <!-- Bouton d'action -->
                                @if($product->stock > 0 && $product->is_approved && $product->status == 'published')
                                    <a href="{{ route('public.producer.product.edit', $product->id) }}" class="block w-full bg-primary-600 text-white text-[10px] xs:text-xs sm:text-xs md:text-sm font-medium py-1.5 xs:py-2 sm:py-2 md:py-2.5 rounded-lg hover:bg-primary-700 transition-colors duration-200 text-center min-h-[36px] xs:min-h-[40px]">
                                        Modifier
                                    </a>
                                @else
                                    <button 
                                        disabled
                                        class="w-full bg-neutral-300 text-neutral-600 text-[10px] xs:text-xs sm:text-xs md:text-sm font-medium py-1.5 xs:py-2 sm:py-2 md:py-2.5 rounded-lg cursor-not-allowed min-h-[36px] xs:min-h-[40px]"
                                    >
                                        @if($product->stock <= 0)
                                            En rupture
                                        @else
                                            En attente
                                        @endif
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-4 text-center">
                    <a href="{{ route('public.producer.products') }}" class="inline-block text-sm md:text-base text-primary-600 hover:text-primary-700 font-medium">
                        Voir tous mes produits →
                    </a>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm p-8 md:p-12 text-center">
                    <div class="w-16 h-16 md:w-24 md:h-24 bg-neutral-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 md:w-12 md:h-12 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <p class="text-neutral-600 font-medium mb-2">Aucun produit pour le moment</p>
                    <p class="text-sm text-neutral-500 mb-6">Commencez par ajouter votre premier produit</p>
                    <a href="{{ route('public.producer.product.create') }}" class="btn btn-primary inline-block">
                        Ajouter un produit
                    </a>
                </div>
            @endif
        </div>

        <!-- Commandes récentes (Desktop seulement) -->
        <div class="hidden lg:block">
            <div class="bg-white rounded-2xl shadow-md p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-neutral-900 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Commandes récentes
                    </h2>
                    <a href="{{ route('public.producer.orders') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm flex items-center gap-1 transition-colors">
                        Voir tout
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
                
                @if($recentOrders->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentOrders->take(5) as $order)
                            <a href="{{ route('public.producer.order.show', $order->id) }}" class="block p-4 bg-gradient-to-r from-neutral-50 to-white border border-neutral-200 rounded-xl hover:border-primary-300 hover:shadow-md transition-all duration-200 group">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-colors">
                                                <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-neutral-900 group-hover:text-primary-600 transition-colors">
                                                    Commande {{ $order->order_number }}
                                                </p>
                                                <p class="text-xs text-neutral-500 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    {{ $order->created_at->format('d/m/Y à H:i') }}
                                                </p>
                                            </div>
                                        </div>
                                        @if($order->customer_name)
                                            <p class="text-sm text-neutral-600 ml-13">
                                                Client: <span class="font-medium">{{ $order->customer_name }}</span>
                                            </p>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                            @if($order->status == 'new') bg-blue-100 text-blue-700
                                            @elseif($order->status == 'confirmed') bg-yellow-100 text-yellow-700
                                            @elseif($order->status == 'preparing') bg-orange-100 text-orange-700
                                            @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            @if($order->status == 'new') Nouvelle
                                            @elseif($order->status == 'confirmed') Confirmée
                                            @elseif($order->status == 'preparing') En préparation
                                            @elseif($order->status == 'delivered') Livrée
                                            @else {{ ucfirst($order->status) }}
                                            @endif
                                        </span>
                                        <svg class="w-5 h-5 text-neutral-400 group-hover:text-primary-600 transition-colors mt-2 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-20 h-20 bg-neutral-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                        </div>
                        <p class="text-neutral-600 font-medium mb-2">Aucune commande pour le moment</p>
                        <p class="text-sm text-neutral-500">Les commandes de vos produits apparaîtront ici</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
