<div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card p-6 animate-fade-in">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Produits</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_products'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-neutral-200">
                <span class="text-sm text-neutral-600">
                    <span class="text-primary-600 font-semibold">{{ $stats['active_products'] }}</span> actifs
                </span>
            </div>
        </div>
        
        <div class="card p-6 animate-fade-in" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Commandes</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-secondary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-neutral-200">
                <span class="text-sm text-neutral-600">
                    <span class="text-orange-600 font-semibold">{{ $stats['pending_orders'] }}</span> en attente
                </span>
            </div>
        </div>
        
        <div class="card p-6 animate-fade-in" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Producteurs</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_producers'] }}</p>
                </div>
                <div class="w-12 h-12 bg-accent-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-neutral-200">
                <span class="text-sm text-neutral-600">
                    <span class="text-green-600 font-semibold">{{ $stats['verified_producers'] }}</span> vérifiés
                </span>
            </div>
        </div>
        
        <div class="card p-6 animate-fade-in" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Catégories</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders & Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="card p-6 animate-fade-in">
            <h2 class="text-xl font-semibold text-neutral-900 mb-4">Commandes récentes</h2>
            <div class="space-y-4">
                @forelse($recent_orders as $order)
                    <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg table-row">
                        <div>
                            <p class="font-semibold text-neutral-900">{{ $order->order_number }}</p>
                            <p class="text-sm text-neutral-600">{{ $order->customer_name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $order->status === 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                            <p class="text-sm text-neutral-600 mt-1">{{ number_format($order->total, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                @empty
                    <p class="text-neutral-500 text-center py-8">Aucune commande récente</p>
                @endforelse
            </div>
        </div>
        
        <!-- Recent Products -->
        <div class="card p-6 animate-fade-in" style="animation-delay: 0.1s">
            <h2 class="text-xl font-semibold text-neutral-900 mb-4">Produits récents</h2>
            <div class="space-y-4">
                @forelse($recent_products as $product)
                    <div class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg table-row">
                        <div>
                            <p class="font-semibold text-neutral-900">{{ $product->name }}</p>
                            <p class="text-sm text-neutral-600">{{ $product->category->name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $product->status === 'published' ? 'bg-green-100 text-green-800' : ($product->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}
                            ">
                                @if($product->status === 'published')
                                    Publié
                                @elseif($product->status === 'pending')
                                    En attente
                                @else
                                    Rejeté
                                @endif
                            </span>
                            <p class="text-sm text-neutral-600 mt-1">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                @empty
                    <p class="text-neutral-500 text-center py-8">Aucun produit récent</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

