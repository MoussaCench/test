@extends('public.layouts.app')

@section('title', 'Mes produits - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <h1 class="text-2xl md:text-3xl font-display font-bold text-neutral-900">Mes produits</h1>
            <a href="{{ route('public.producer.product.create') }}" class="btn btn-primary text-sm px-4 py-2 whitespace-nowrap">
                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajouter un produit
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulaire de recherche et filtrage -->
        <div class="bg-white rounded-lg shadow-sm border border-neutral-200 p-6 mb-6">
            <form id="producer-products-search-form" action="{{ route('public.producer.products') }}" method="GET" class="space-y-4" onsubmit="return false;">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Recherche -->
                    <div class="md:col-span-2">
                        <label for="search" class="block text-sm font-medium text-neutral-700 mb-2">Rechercher</label>
                        <div class="flex gap-2">
                            <input 
                                type="text" 
                                name="search" 
                                id="search"
                                value="{{ request('search') }}"
                                placeholder="Nom, description..."
                                class="flex-1 px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            >
                            <button type="button" class="search-btn px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Filtre par statut -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-neutral-700 mb-2">Statut</label>
                        <select 
                            name="status" 
                            id="status"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        >
                            <option value="">Tous</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publiés</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetés</option>
                        </select>
                    </div>
                    
                    <!-- Filtre par catégorie -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-neutral-700 mb-2">Catégorie</label>
                        <select 
                            name="category" 
                            id="category"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        >
                            <option value="">Toutes</option>
                            @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div id="products-table-container">
        @if($products->count() > 0)
            <!-- Mobile: Cards View -->
            <div class="lg:hidden space-y-4">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-sm border border-neutral-200 p-4">
                        <div class="flex items-start gap-4 mb-3">
                            <div class="w-20 h-20 bg-neutral-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($product->images && is_array($product->images) && count($product->images) > 0 && !empty($product->images[0]))
                                    <img src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                        <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-sm font-semibold text-neutral-900 truncate mb-1">{{ $product->name }}</h3>
                                <p class="text-xs text-neutral-500 mb-2">{{ $product->category->name ?? 'N/A' }}</p>
                                <div class="flex items-center gap-2 mb-2">
                                    <p class="text-sm font-bold text-primary-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                    <span class="text-xs text-neutral-500">/ {{ $product->unit }}</span>
                                </div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-xs text-neutral-600">Stock: <strong>{{ $product->stock }}</strong></span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                        @if($product->status == 'published' && !$product->has_pending_changes && !$product->modification_rejected) bg-green-100 text-green-700
                                        @elseif($product->status == 'pending' || $product->has_pending_changes) bg-yellow-100 text-yellow-700
                                        @elseif($product->modification_rejected) bg-orange-100 text-orange-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        @if($product->status == 'published' && !$product->has_pending_changes && !$product->modification_rejected) Publié
                                        @elseif($product->status == 'pending') En attente
                                        @elseif($product->has_pending_changes) Modif. en attente
                                        @elseif($product->modification_rejected) Modif rejetée
                                        @else Rejeté
                                        @endif
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('public.producer.product.edit', $product->id) }}" class="flex-1 text-center px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded-lg hover:bg-primary-700 transition-colors">
                                        Modifier
                                    </a>
                                    <a href="{{ route('public.products.show', $product->slug) }}" class="px-3 py-1.5 border border-neutral-300 text-neutral-600 text-xs font-medium rounded-lg hover:bg-neutral-50 transition-colors">
                                        Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Desktop: Table View -->
            <div class="hidden lg:block bg-white rounded-lg shadow-sm border border-neutral-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-50 border-b border-neutral-200">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Produit</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Catégorie</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Prix</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Stock</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-neutral-700 uppercase tracking-wider">Statut</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-neutral-700 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @foreach($products as $product)
                                <tr class="hover:bg-neutral-50 transition-colors">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-16 h-16 bg-neutral-100 rounded-lg overflow-hidden flex-shrink-0">
                                                @if($product->images && is_array($product->images) && count($product->images) > 0 && !empty($product->images[0]))
                                                    <img src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center bg-primary-50">
                                                        <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <h3 class="text-sm font-semibold text-neutral-900 truncate mb-1">{{ $product->name }}</h3>
                                                @if($product->short_description)
                                                    <p class="text-xs text-neutral-500 line-clamp-1">{{ $product->short_description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="text-sm text-neutral-700">{{ $product->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div>
                                            <p class="text-sm font-bold text-primary-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                            <p class="text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="text-sm font-medium text-neutral-700">{{ $product->stock }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                            @if($product->status == 'published' && !$product->has_pending_changes) bg-green-100 text-green-700
                                            @elseif($product->status == 'pending' || $product->has_pending_changes) bg-yellow-100 text-yellow-700
                                            @else bg-red-100 text-red-700
                                            @endif">
                                            @if($product->status == 'published' && !$product->has_pending_changes) Publié
                                            @elseif($product->status == 'pending') En attente
                                            @elseif($product->has_pending_changes) Modif. en attente
                                            @else Rejeté
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('public.producer.product.edit', $product->id) }}" class="p-2 text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Modifier">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                            <a href="{{ route('public.products.show', $product->slug) }}" class="p-2 text-neutral-600 hover:bg-neutral-100 rounded-lg transition-colors" title="Voir">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-soft p-12 text-center">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucun produit</h3>
                <p class="text-neutral-600 mb-6">Commencez par ajouter votre premier produit.</p>
                <a href="{{ route('public.producer.product.create') }}" class="btn btn-primary inline-block">Ajouter un produit</a>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection




