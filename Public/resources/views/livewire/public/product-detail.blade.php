<div>
    <div class="container mx-auto px-3 sm:px-4 md:px-6 py-4 sm:py-6 md:py-8 lg:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 md:gap-8 lg:gap-12">
            <!-- Images -->
            <div class="fade-in-up" style="animation-delay: 0.1s; opacity: 0;">
                <div class="bg-white rounded-2xl shadow-large overflow-hidden mb-4 group/image">
                    <div class="aspect-square bg-gradient-to-br from-neutral-100 to-neutral-200 relative">
                        @if($product->images && is_array($product->images) && count($product->images) > 0 && isset($product->images[$selectedImage]) && !empty($product->images[$selectedImage]))
                            <img 
                                src="{{ $product->images[$selectedImage] }}" 
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover/image:scale-105"
                                onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200\'><svg class=\'w-32 h-32 text-primary-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'></path></svg></div>'"
                            >
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200">
                                <svg class="w-32 h-32 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent opacity-0 group-hover/image:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
                
                @if($product->images && is_array($product->images) && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($product->images as $index => $image)
                            @if(!empty($image))
                                <button 
                                    wire:click="$set('selectedImage', {{ $index }})"
                                    class="aspect-square rounded-xl overflow-hidden border-2 {{ $selectedImage === $index ? 'border-primary-600 ring-2 ring-primary-200' : 'border-neutral-200' }} hover:border-primary-400 transition-all duration-300 transform hover:scale-105 group/thumb"
                                >
                                    <img src="{{ $image }}" alt="Image {{ $index + 1 }}" class="w-full h-full object-cover transition-transform duration-300 group-hover/thumb:scale-110" onerror="this.style.display='none';">
                                </button>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Détails -->
            <div class="fade-in-up" style="animation-delay: 0.2s; opacity: 0;">
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-large p-3 sm:p-4 md:p-6 lg:p-8 xl:p-10">
                    <div class="mb-4 sm:mb-5 md:mb-6">
                        <span class="inline-block bg-gradient-to-r from-primary-100 to-primary-50 text-primary-700 text-xs sm:text-sm font-semibold px-2 sm:px-3 md:px-4 py-1 sm:py-1.5 md:py-2 rounded-full mb-3 sm:mb-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                            {{ $product->category->name }}
                        </span>
                        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-display font-bold text-neutral-900 mb-3 sm:mb-4 md:mb-6 leading-tight">
                            {{ $product->name }}
                        </h1>
                        @if($product->short_description)
                            <p class="text-neutral-600 leading-relaxed mb-4">
                                {{ $product->short_description }}
                            </p>
                        @endif
                        @if($product->long_description)
                            <div class="text-neutral-600 leading-relaxed">
                                {!! nl2br(e($product->long_description)) !!}
                            </div>
                        @endif
                    </div>
                    
                    <div class="border-t border-b border-neutral-200 py-4 sm:py-6 md:py-8 my-4 sm:my-6 md:my-8 bg-gradient-to-r from-neutral-50 to-transparent -mx-3 sm:-mx-4 md:-mx-6 lg:-mx-8 px-3 sm:px-4 md:px-6 lg:px-8">
                        <div class="flex flex-col xs:flex-row items-start xs:items-baseline gap-2 xs:gap-0 mb-4 sm:mb-5 md:mb-6">
                            <span class="text-3xl sm:text-4xl md:text-5xl font-bold bg-gradient-to-r from-primary-600 to-primary-500 bg-clip-text text-transparent">
                                {{ number_format($product->price, 0, ',', ' ') }} FCFA
                            </span>
                            <span class="text-neutral-500 xs:ml-3 text-sm sm:text-base md:text-lg">/ {{ $product->unit }}</span>
                        </div>
                        
                        <div class="flex items-center space-x-4 mb-6">
                            <span class="text-sm font-medium text-neutral-600">Stock disponible :</span>
                            <span class="font-bold text-lg px-3 py-1.5 rounded-lg {{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} transition-all duration-300">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                        </div>
                        
                        <div class="mb-6">
                            <p class="text-sm text-neutral-600 mb-2">Producteur :</p>
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                                    <span class="text-primary-600 font-bold">{{ substr($product->producer->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-neutral-900">{{ $product->producer->name }}</p>
                                    @if($product->producer->producerProfile && $product->producer->producerProfile->is_verified)
                                        <span class="text-xs text-primary-600 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            Vérifié
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informations produit officielles -->
                        <div class="mt-6 pt-6 border-t border-neutral-200 space-y-3">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-neutral-900">Origine</p>
                                    <p class="text-sm text-neutral-600">Village de {{ $product->origine ?? 'Sénégal' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-neutral-900">Disponibilité</p>
                                    <p class="text-sm text-neutral-600">Disponible en sacs ou en vrac</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-neutral-900">Qualité</p>
                                    <p class="text-sm text-neutral-600">Produit 100% local</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-neutral-900">Contrôle qualité</p>
                                    <p class="text-sm text-neutral-600">Contrôle qualité effectué avant livraison</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-primary-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold text-neutral-900">Livraison</p>
                                    <p class="text-sm text-neutral-600">Livraison rapide à Dakar et Kaolack</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quantité -->
                    <div class="mb-6 sm:mb-8">
                        <label class="block text-sm font-semibold text-neutral-700 mb-2 sm:mb-3">Quantité</label>
                        <div class="flex items-center space-x-3 sm:space-x-4">
                            <button 
                                wire:click="decrementQuantity"
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl border-2 border-neutral-300 flex items-center justify-center hover:border-primary-600 hover:text-primary-600 hover:bg-primary-50 transition-all duration-300 transform hover:scale-110 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                                {{ $quantity <= 1 ? 'disabled' : '' }}
                            >
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            <input 
                                type="number" 
                                wire:model="quantity"
                                min="1"
                                max="{{ $product->stock }}"
                                class="w-20 sm:w-24 text-center font-bold text-base sm:text-lg border-2 border-neutral-300 rounded-lg sm:rounded-xl py-2 sm:py-3 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300"
                            >
                            <button 
                                wire:click="incrementQuantity"
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-lg sm:rounded-xl border-2 border-neutral-300 flex items-center justify-center hover:border-primary-600 hover:text-primary-600 hover:bg-primary-50 transition-all duration-300 transform hover:scale-110 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                                {{ $quantity >= $product->stock ? 'disabled' : '' }}
                            >
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="space-y-3 sm:space-y-4">
                        <div class="flex flex-col sm:flex-row gap-3">
                            @auth
                                @if(!auth()->user()->isProducer())
                                    <button 
                                        wire:click="addToCart"
                                        class="btn btn-primary flex-1 text-base sm:text-lg py-3 sm:py-4 md:py-5 flex items-center justify-center gap-2 shadow-xl hover:shadow-2xl transform hover:scale-[1.02] active:scale-[0.98]"
                                        {{ $product->stock <= 0 ? 'disabled' : '' }}
                                    >
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <span>Ajouter au panier</span>
                                    </button>
                                @else
                                    <div class="bg-yellow-50 border-2 border-yellow-300 rounded-lg p-4 text-center flex-1">
                                        <svg class="w-8 h-8 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        <p class="text-sm font-semibold text-yellow-800 mb-1">Les producteurs ne peuvent pas commander</p>
                                        <p class="text-xs text-yellow-600">Passez en mode client pour commander</p>
                                    </div>
                                @endif
                            @else
                                <button 
                                    wire:click="addToCart"
                                    class="btn btn-primary flex-1 text-lg py-5 flex items-center justify-center gap-2 shadow-xl hover:shadow-2xl transform hover:scale-[1.02] active:scale-[0.98]"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}
                                >
                                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>Ajouter au panier</span>
                                </button>
                            @endauth
                            @php
                                $isFavorite = in_array($product->id, session('favorites', []));
                            @endphp
                            <button 
                                onclick="toggleFavorite({{ $product->id }}, this)"
                                class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-lg sm:rounded-xl border-2 {{ $isFavorite ? 'border-red-500 bg-red-50' : 'border-neutral-300 bg-white' }} flex items-center justify-center hover:border-red-500 hover:bg-red-50 transition-all duration-300 transform hover:scale-110 active:scale-95 favorite-btn"
                                data-product-id="{{ $product->id }}"
                                aria-label="{{ $isFavorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                            >
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 transition-colors duration-200 {{ $isFavorite ? 'text-red-500 fill-red-500' : 'text-neutral-600' }}" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                        </div>
                        @if($product->producer && $product->producer->phone)
                            <a 
                                href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $product->producer->phone) }}?text={{ urlencode('Bonjour, je suis intéressé par : ' . $product->name) }}"
                                target="_blank"
                                class="btn bg-green-600 text-white hover:bg-green-700 w-full text-base sm:text-lg py-3 sm:py-4 flex items-center justify-center space-x-2"
                            >
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                                <span>Contacter via WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

