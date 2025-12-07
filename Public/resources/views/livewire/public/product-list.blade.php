<div>
    <!-- Filtres Desktop -->
    <div class="hidden md:block bg-white shadow-large rounded-2xl p-6 md:p-8 mb-10 fade-in-up border border-neutral-100">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Recherche -->
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Rechercher un produit..." 
                    class="input w-full"
                >
            </div>
            
            <!-- Catégorie -->
            <div class="md:w-64">
                <select wire:model.live="categoryFilter" class="input">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Tri -->
            <div class="md:w-48">
                <select wire:model.live="sortBy" class="input">
                    <option value="latest">Plus récents</option>
                    <option value="price_asc">Prix croissant</option>
                    <option value="price_desc">Prix décroissant</option>
                    <option value="name">Nom A-Z</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Mobile Filters Panel -->
    <div id="mobile-filters-panel" class="md:hidden fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" id="mobile-filters-overlay"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl shadow-2xl max-h-[80vh] overflow-y-auto transform translate-y-full transition-transform duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-neutral-900">Filtres</h2>
                    <button id="mobile-filters-close" class="w-8 h-8 rounded-full border border-neutral-300 flex items-center justify-center hover:bg-neutral-50">
                        <svg class="w-5 h-5 text-neutral-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="space-y-4">
                    <!-- Recherche -->
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Rechercher</label>
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Rechercher un produit..." 
                            class="input w-full"
                        >
                    </div>
                    
                    <!-- Catégorie -->
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Catégorie</label>
                        <select wire:model.live="categoryFilter" class="input w-full">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Tri -->
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Trier par</label>
                        <select wire:model.live="sortBy" class="input w-full">
                            <option value="latest">Plus récents</option>
                            <option value="price_asc">Prix croissant</option>
                            <option value="price_desc">Prix décroissant</option>
                            <option value="name">Nom A-Z</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des produits -->
    @if($products->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 xs:gap-2.5 sm:gap-3 md:gap-4 lg:gap-5 xl:gap-6">
            @foreach($products as $index => $product)
                <div 
                    class="bg-white rounded-lg shadow-sm overflow-hidden transition-all duration-300 hover:shadow-md" 
                    style="animation-delay: {{ $index * 0.05 }}s;"
                    wire:key="product-{{ $product->id }}"
                >
                    <div class="relative">
                        <a href="{{ route('public.products.show', $product->slug) }}" class="block">
                            <div class="relative h-36 xs:h-40 sm:h-44 md:h-52 lg:h-60 xl:h-68 2xl:h-72 bg-neutral-100 overflow-hidden">
                                @if($product->images && count($product->images) > 0)
                                    <img 
                                        src="{{ $product->images[0] }}" 
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200">
                                        <svg class="w-12 h-12 md:w-16 md:h-16 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                
                                <!-- Badge Favori (icône cœur) -->
                                <button 
                                    class="absolute top-2 right-2 w-8 h-8 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white transition-colors duration-200 z-10 favorite-btn"
                                    data-product-id="{{ $product->id }}"
                                    onclick="event.preventDefault(); event.stopPropagation(); toggleFavorite({{ $product->id }}, this);"
                                    aria-label="Ajouter aux favoris"
                                >
                                    @php
                                        $isFavorite = in_array($product->id, session('favorites', []));
                                    @endphp
                                    <svg class="w-4 h-4 transition-colors duration-200 {{ $isFavorite ? 'text-red-500 fill-red-500' : 'text-neutral-600' }}" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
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
                            
                            <!-- Prix -->
                            <div class="mb-1.5 xs:mb-2 sm:mb-3">
                                <p class="text-xs xs:text-sm sm:text-base md:text-lg font-bold text-primary-600">
                                    {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                </p>
                                @if($product->unit)
                                    <p class="text-[9px] xs:text-[10px] sm:text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                @endif
                            </div>
                        </a>
                        
                        <!-- Bouton d'action -->
                        @if($product->stock > 0)
                            @auth
                                @if(!auth()->user()->isProducer())
                                    <button 
                                        wire:click="addToCart({{ $product->id }})"
                                        class="w-full bg-primary-600 text-white text-[10px] xs:text-xs sm:text-sm font-medium py-1.5 xs:py-2 sm:py-2.5 rounded-lg hover:bg-primary-700 transition-colors duration-200 min-h-[36px] xs:min-h-[40px]"
                                    >
                                        Ajouter au panier
                                    </button>
                                @else
                                    <div class="w-full bg-yellow-50 border border-yellow-200 rounded-lg p-1 xs:p-1.5 sm:p-2 text-center">
                                        <p class="text-[9px] xs:text-[10px] sm:text-xs text-yellow-800 font-medium leading-tight">Les producteurs ne peuvent pas commander</p>
                                        <p class="text-[9px] xs:text-[10px] sm:text-xs text-yellow-600 mt-0.5 leading-tight">Passez en mode client</p>
                                    </div>
                                @endif
                            @else
                                <button 
                                    wire:click="addToCart({{ $product->id }})"
                                    class="w-full bg-primary-600 text-white text-[10px] xs:text-xs sm:text-sm font-medium py-1.5 xs:py-2 sm:py-2.5 rounded-lg hover:bg-primary-700 transition-colors duration-200 min-h-[36px] xs:min-h-[40px]"
                                >
                                    Ajouter au panier
                                </button>
                            @endauth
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
        
        <!-- Pagination -->
        <div class="mt-8">
            {{ $products->links('livewire.components.pagination.tailwind') }}
        </div>
    @else
        <div class="text-center py-16 animate-fade-in">
            <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="text-xl font-semibold text-neutral-700 mb-2">Aucun produit trouvé</h3>
            <p class="text-neutral-500">Essayez de modifier vos critères de recherche</p>
        </div>
    @endif
</div>

