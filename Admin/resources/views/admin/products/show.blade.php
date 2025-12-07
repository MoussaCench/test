@extends('admin.layouts.app')

@section('title', 'Détails Produit - Admin Senrecolte')
@section('page-title', 'Détails du Produit')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral-900">{{ $product->name }}</h2>
            <p class="text-neutral-600 mt-1">Informations détaillées du produit</p>
        </div>
        <div class="flex gap-2">
            @if($product->status == 'pending' || ($product->has_pending_changes && !$product->is_approved))
                <form action="{{ route('admin.products.approve', $product->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        @if($product->has_pending_changes)
                            Approuver les modifications
                        @else
                            Approuver
                        @endif
                    </button>
                </form>
                <form action="{{ route('admin.products.reject', $product->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Rejeter
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.products.edit', $product->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition-colors flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </form>
            <a href="{{ route('admin.products.index') }}" class="bg-neutral-200 text-neutral-700 px-6 py-3 rounded-lg hover:bg-neutral-300 transition-colors">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Images -->
            @php
                $imagesToDisplay = [];
                if ($product->image_urls && is_array($product->image_urls) && count($product->image_urls) > 0) {
                    $imagesToDisplay = $product->image_urls;
                } elseif ($product->images && is_array($product->images) && count($product->images) > 0) {
                    // Fallback: normaliser les chemins d'images
                    $publicUrl = env('PUBLIC_APP_URL', 'http://127.0.0.1:8001');
                    foreach ($product->images as $image) {
                        if (!empty($image)) {
                            if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
                                $imagesToDisplay[] = $image;
                            } else {
                                $relativePath = ltrim(str_replace(['/storage/', 'storage/'], '', $image), '/');
                                $imagesToDisplay[] = rtrim($publicUrl, '/') . '/storage/' . $relativePath;
                            }
                        }
                    }
                }
            @endphp
            @if(count($imagesToDisplay) > 0)
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-neutral-900 mb-4">Images</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($imagesToDisplay as $image)
                            @if($image && !empty($image))
                                <div class="aspect-square bg-neutral-200 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow duration-300">
                                    <img src="{{ $image }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center bg-neutral-200 rounded-xl\'><svg class=\'w-16 h-16 text-neutral-400\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'></path></svg></div>'">
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Modifications en attente -->
            @if($product->has_pending_changes && $product->pending_data)
                <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl shadow-md p-6">
                    <h3 class="text-lg font-semibold text-yellow-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        Modifications en attente
                    </h3>
                    <p class="text-sm text-yellow-800 mb-4">Les modifications suivantes sont en attente de validation. L'ancienne version reste visible dans le catalogue.</p>
                    <div class="grid grid-cols-2 gap-4 bg-white rounded-lg p-4">
                        <div>
                            <label class="text-xs font-medium text-neutral-600">Nom</label>
                            <p class="text-sm font-semibold text-neutral-900 mt-1">{{ $product->pending_data['name'] ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-neutral-600">Prix</label>
                            <p class="text-sm font-semibold text-primary-600 mt-1">{{ number_format($product->pending_data['price'] ?? 0, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-neutral-600">Stock</label>
                            <p class="text-sm font-semibold text-neutral-900 mt-1">{{ $product->pending_data['stock'] ?? 0 }}</p>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-neutral-600">Unité</label>
                            <p class="text-sm font-semibold text-neutral-900 mt-1">{{ $product->pending_data['unit'] ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Description -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Description</h3>
                <p class="text-neutral-700 whitespace-pre-line">{{ $product->description ?? 'Aucune description' }}</p>
            </div>

            <!-- Informations produit -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">
                    @if($product->has_pending_changes)
                        Informations actuelles (visibles dans le catalogue)
                    @else
                        Informations produit
                    @endif
                </h3>
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Catégorie</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $product->category->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Producteur</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $product->producer->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Prix</label>
                        <p class="text-primary-600 font-bold text-xl mt-1">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Unité</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $product->unit }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Stock</label>
                        <p class="text-neutral-900 font-semibold mt-1 {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Origine</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $product->origine ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statut -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Statut</h3>
                <div class="space-y-3">
                    <div>
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold
                            @if($product->status == 'published') bg-green-100 text-green-700
                            @elseif($product->status == 'pending') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700
                            @endif">
                            @if($product->status == 'published') Publié
                            @elseif($product->status == 'pending') En attente
                            @else Rejeté
                            @endif
                        </span>
                    </div>
                    @if($product->has_pending_changes)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm font-semibold text-yellow-800 mb-1">⚠️ Modifications en attente</p>
                            <p class="text-xs text-yellow-700">Ce produit a des modifications en attente de validation. L'ancienne version reste visible dans le catalogue.</p>
                        </div>
                    @endif
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Approuvé</label>
                        <p class="mt-1">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $product->is_approved ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_approved ? 'Oui' : 'Non' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Actif</label>
                        <p class="mt-1">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_active ? 'Oui' : 'Non' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Dates</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="text-neutral-600">Créé le</label>
                        <p class="text-neutral-900 font-medium mt-1">{{ $product->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-neutral-600">Modifié le</label>
                        <p class="text-neutral-900 font-medium mt-1">{{ $product->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




