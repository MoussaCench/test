@extends('public.layouts.app')

@section('title', 'Mes favoris - Senrecolte')

@section('content')
<div class="bg-neutral-50 min-h-screen py-6 md:py-8">
    <div class="container mx-auto px-4">
        <!-- En-tête -->
        <div class="mb-6 md:mb-8">
            <h1 class="text-2xl md:text-3xl font-display font-bold text-neutral-900 mb-2">
                Mes favoris
            </h1>
            <p class="text-neutral-600">
                @php
                    $favoritesCount = count(session('favorites', []));
                @endphp
                @if($favoritesCount > 0)
                    {{ $favoritesCount }} produit{{ $favoritesCount > 1 ? 's' : '' }} en favoris
                @else
                    Aucun produit en favoris pour le moment
                @endif
            </p>
        </div>

        @if($favorites->count() > 0)
            <!-- Grille de produits -->
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 xs:gap-2.5 sm:gap-3 md:gap-4 lg:gap-5 xl:gap-6">
                @foreach($favorites as $product)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-neutral-100 hover:shadow-md transition-all duration-200 group">
                        <div class="relative">
                            <a href="{{ route('public.products.show', $product->slug) }}" class="block">
                                <div class="relative h-32 xs:h-36 sm:h-40 md:h-44 lg:h-48 xl:h-52 bg-neutral-100 overflow-hidden">
                                    @if($product->images && count($product->images) > 0)
                                        <img src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200">
                                            <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Badge Favori (icône cœur remplie) -->
                                    <button 
                                        class="absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white transition-colors duration-200 z-10 favorite-btn"
                                        data-product-id="{{ $product->id }}"
                                        onclick="event.preventDefault(); event.stopPropagation(); toggleFavorite({{ $product->id }}, this);"
                                        aria-label="Retirer des favoris"
                                    >
                                        <svg class="w-4 h-4 text-red-500 fill-red-500 transition-colors duration-200" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    </button>

                                    <!-- Badges statut -->
                                    @if($product->stock <= 0)
                                        <span class="absolute top-2 left-2 bg-neutral-600 text-white text-xs font-semibold px-2 py-1 rounded">
                                            EN RUPTURE
                                        </span>
                                    @elseif($product->views > 50)
                                        <span class="absolute top-2 left-2 bg-primary-600 text-white text-xs font-semibold px-2 py-1 rounded">
                                            TOP VENTES
                                        </span>
                                    @endif
                                </div>
                            </a>
                        </div>
                        
                        <div class="p-2 xs:p-2.5 sm:p-3 md:p-4">
                            <a href="{{ route('public.products.show', $product->slug) }}" class="block">
                                <h3 class="font-semibold text-[11px] xs:text-xs sm:text-sm md:text-base text-neutral-900 line-clamp-2 mb-1 xs:mb-1.5 sm:mb-2 min-h-[2.25rem] xs:min-h-[2.5rem] sm:min-h-[3rem] md:min-h-0 leading-tight">
                                    {{ $product->name }}
                                </h3>
                                
                                @if($product->category)
                                    <p class="text-[9px] xs:text-[10px] sm:text-xs text-neutral-500 mb-1 xs:mb-1.5 sm:mb-2">{{ $product->category->name }}</p>
                                @endif
                                
                                <!-- Prix -->
                                <div class="mb-2 xs:mb-2.5 sm:mb-3">
                                    <p class="text-xs xs:text-sm sm:text-base md:text-lg font-bold text-red-600">
                                        {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                    </p>
                                    @if($product->unit)
                                        <p class="text-[9px] xs:text-[10px] sm:text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                    @endif
                                </div>
                            </a>
                            
                            <!-- Bouton d'action -->
                            @if($product->stock > 0)
                                <button 
                                    onclick="window.location.href='{{ route('public.products.show', $product->slug) }}'"
                                    class="w-full bg-primary-600 text-white text-[10px] xs:text-xs sm:text-sm font-medium py-1.5 xs:py-2 sm:py-2.5 rounded-lg hover:bg-primary-700 transition-colors duration-200 min-h-[36px] xs:min-h-[40px]"
                                >
                                    Voir le produit
                                </button>
                            @else
                                <button 
                                    disabled
                                    class="w-full bg-neutral-300 text-neutral-600 text-[10px] xs:text-xs sm:text-sm font-medium py-1.5 xs:py-2 sm:py-2.5 rounded-lg cursor-not-allowed min-h-[36px] xs:min-h-[40px]"
                                >
                                    Indisponible
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- État vide -->
            <div class="bg-white rounded-2xl shadow-md p-8 md:p-12 text-center">
                <div class="w-20 h-20 md:w-24 md:h-24 bg-neutral-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 md:w-12 md:h-12 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-neutral-900 mb-2">
                    Aucun favori pour le moment
                </h2>
                <p class="text-neutral-600 mb-6">
                    Commencez à ajouter des produits à vos favoris en cliquant sur l'icône cœur !
                </p>
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2 btn btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Découvrir les produits
                </a>
            </div>
        @endif
    </div>
</div>
@endsection






