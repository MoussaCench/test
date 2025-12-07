<div>
    @if(count($products) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4 md:gap-6 lg:gap-8">
            <!-- Liste des articles -->
            <div class="lg:col-span-2 space-y-2.5 sm:space-y-3 md:space-y-4">
                @foreach($products as $index => $item)
                    <div class="bg-white rounded-lg shadow-sm border border-neutral-200 overflow-hidden">
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 p-3 sm:p-4">
                            <!-- Image -->
                            <div class="w-full sm:w-24 h-32 sm:h-24 md:w-32 md:h-32 bg-neutral-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($item['product']->images && count($item['product']->images) > 0)
                                    <img 
                                        src="{{ $item['product']->images[0] }}" 
                                        alt="{{ $item['product']->name }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                        <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Informations principales -->
                            <div class="flex-1 min-w-0">
                                <!-- En-tête avec nom et bouton supprimer -->
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1 min-w-0 pr-2">
                                        <h3 class="text-sm sm:text-base md:text-lg font-bold text-neutral-900 mb-1">
                                            {{ $item['product']->name }}
                                        </h3>
                                        <p class="text-xs text-neutral-500 mb-1">
                                            {{ $item['product']->category->name ?? 'N/A' }} • {{ $item['product']->producer->name ?? 'N/A' }}
                                        </p>
                                    </div>
                                    <button 
                                        wire:click="removeItem({{ $index }})"
                                        class="text-red-500 hover:text-red-600 hover:bg-red-50 rounded p-1.5 flex-shrink-0"
                                        aria-label="Retirer du panier"
                                    >
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                
                                <!-- Prix unitaire -->
                                <div class="mb-2 sm:mb-3">
                                    <p class="text-xs sm:text-sm text-neutral-600">
                                        {{ number_format($item['product']->price, 0, ',', ' ') }} FCFA / {{ $item['product']->unit }}
                                    </p>
                                </div>
                                
                                <!-- Quantité et prix total -->
                                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-0">
                                    <!-- Contrôle quantité -->
                                    <div class="flex items-center gap-2 border border-neutral-300 rounded-lg">
                                        <button 
                                            wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] - 1 }})"
                                            class="w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center hover:bg-neutral-100 transition-colors"
                                        >
                                            <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                            </svg>
                                        </button>
                                        <span class="font-semibold text-neutral-900 w-8 sm:w-10 text-center text-sm sm:text-base">{{ $item['quantity'] }}</span>
                                        <button 
                                            wire:click="updateQuantity({{ $index }}, {{ $item['quantity'] + 1 }})"
                                            class="w-8 h-8 sm:w-9 sm:h-9 flex items-center justify-center hover:bg-neutral-100 transition-colors"
                                        >
                                            <svg class="w-4 h-4 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    
                                    <!-- Prix total -->
                                    <div class="text-left sm:text-right">
                                        <p class="text-base sm:text-lg md:text-xl font-bold text-primary-600">
                                            {{ number_format($item['product']->price * $item['quantity'], 0, ',', ' ') }} FCFA
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <div class="bg-white rounded-xl shadow-md p-4 border border-red-100">
                    <button 
                        wire:click="clearCart"
                        class="text-red-600 hover:text-red-700 hover:bg-red-50 font-semibold transition-all duration-300 px-4 py-2.5 rounded-lg w-full text-sm"
                    >
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Vider le panier</span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Résumé de commande -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-3 sm:p-4 md:p-5 lg:p-6 sticky top-16 sm:top-20 md:top-24 border border-neutral-100 max-h-[calc(100vh-8rem)] overflow-y-auto">
                    <h2 class="text-base sm:text-lg font-bold text-neutral-900 mb-3 sm:mb-4">Résumé de commande</h2>
                    
                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm text-neutral-600">
                            <span>Sous-total</span>
                            <span class="font-semibold">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm text-neutral-600">
                            <span>Livraison</span>
                            <span class="font-semibold text-primary-600">Gratuite</span>
                        </div>
                        <div class="border-t border-neutral-200 pt-3 flex justify-between text-base font-bold text-neutral-900">
                            <span>Total</span>
                            <span class="text-primary-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>

                    <a href="{{ route('public.products.index') }}" class="btn btn-outline w-full mb-3 block text-center text-sm py-2.5">
                        Continuer mes achats
                    </a>
                    
                    @auth
                        @if(!auth()->user()->isProducer())
                            <a href="{{ route('public.orders.checkout') }}" class="btn btn-primary w-full py-3 shadow-lg hover:shadow-xl transition-all duration-300 block text-center text-sm font-semibold">
                                <span class="flex items-center justify-center gap-2">
                                    <span>Passer la commande</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </span>
                            </a>
                        @else
                            <div class="bg-yellow-50 border-2 border-yellow-300 rounded-lg p-4 text-center">
                                <svg class="w-8 h-8 text-yellow-600 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="text-sm font-semibold text-yellow-800 mb-1">Les producteurs ne peuvent pas commander</p>
                                <p class="text-xs text-yellow-600">Passez en mode client pour commander</p>
                            </div>
                        @endif
                    @else
                        <a href="{{ route('public.orders.checkout') }}" class="btn btn-primary w-full py-3 shadow-lg hover:shadow-xl transition-all duration-300 block text-center text-sm font-semibold">
                            <span class="flex items-center justify-center gap-2">
                                <span>Passer la commande</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </span>
                        </a>
                        <p class="text-xs text-neutral-500 text-center mt-2">
                            <a href="{{ route('public.login') }}" class="text-primary-600 hover:text-primary-700 font-medium underline">Connectez-vous</a> 
                            pour garder les traces de vos commandes
                        </p>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-md p-8 md:p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-neutral-900 mb-2">Votre panier est vide</h3>
            <p class="text-neutral-600 mb-6 text-sm">Découvrez nos produits et ajoutez-les à votre panier</p>
            <a href="{{ route('public.products.index') }}" class="btn btn-primary inline-block px-6 py-3 text-sm">
                <span class="flex items-center gap-2">
                    <span>Explorer le catalogue</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </span>
            </a>
        </div>
    @endif
</div>

