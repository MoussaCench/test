@extends('admin.layouts.app')

@section('title', 'Produits - Admin Senrecolte')
@section('page-title', 'Gestion des Produits')

@section('content')
<div class="space-y-6">
    <!-- Barre de recherche et filtres -->
    <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
        <form method="GET" action="{{ route('admin.products.index') }}" id="search-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, description, producteur..." autocomplete="off" class="w-full pl-10 pr-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        <svg class="w-5 h-5 text-neutral-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Filtre statut -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Statut</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Tous</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Publiés</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetés</option>
                    </select>
                </div>

                <!-- Filtre catégorie -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Catégorie</label>
                    <select name="category_id" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 bg-white">
                        <option value="">Toutes</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                    Filtrer
                </button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-all duration-200 font-medium">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des produits -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-neutral-200" id="results-container">
        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Produit</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Producteur</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Catégorie</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Prix</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Stock</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Statut</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-neutral-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($products as $product)
                            <tr class="hover:bg-neutral-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 h-24 bg-neutral-200 rounded-xl overflow-hidden flex-shrink-0 shadow-sm hover:shadow-md transition-shadow duration-300">
                                            @php
                                                $imageUrl = null;
                                                if ($product->image_urls && is_array($product->image_urls) && count($product->image_urls) > 0 && !empty($product->image_urls[0])) {
                                                    $imageUrl = $product->image_urls[0];
                                                } elseif ($product->images && is_array($product->images) && count($product->images) > 0 && !empty($product->images[0])) {
                                                    // Fallback: utiliser directement images si image_urls n'est pas disponible
                                                    $imageUrl = $product->images[0];
                                                    // Normaliser le chemin si nécessaire
                                                    if (!str_starts_with($imageUrl, 'http://') && !str_starts_with($imageUrl, 'https://')) {
                                                        $relativePath = ltrim(str_replace(['/storage/', 'storage/'], '', $imageUrl), '/');
                                                        $publicUrl = env('PUBLIC_APP_URL', 'http://127.0.0.1:8001');
                                                        $imageUrl = rtrim($publicUrl, '/') . '/storage/' . $relativePath;
                                                    }
                                                }
                                            @endphp
                                            @if($imageUrl)
                                                <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200" style="display: none;">
                                                    <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-200">
                                                    <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-neutral-900">{{ $product->name }}</p>
                                            <p class="text-xs text-neutral-500 line-clamp-1">{{ Str::limit($product->description ?? 'Pas de description', 50) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-neutral-700">{{ $product->producer->name ?? 'N/A' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-neutral-700">{{ $product->category->name ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-primary-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                    <p class="text-xs text-neutral-500">/ {{ $product->unit }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm font-medium {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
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
                                        @if($product->has_pending_changes)
                                            <span class="inline-flex items-center gap-1 text-xs text-yellow-600 font-medium">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                </svg>
                                                Modifications à valider
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.show', $product->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Voir détails">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Modifier">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Supprimer">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                        @if($product->status == 'pending' || $product->has_pending_changes)
                                            <form action="{{ route('admin.products.approve', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Approuver">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.products.reject', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Rejeter">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-neutral-200" id="pagination-container">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucun produit</h3>
                <p class="text-neutral-600">Aucun produit ne correspond à vos critères de recherche.</p>
            </div>
        @endif
    </div>
</div>

@endsection
