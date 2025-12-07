@extends('admin.layouts.app')

@section('title', 'Détails Producteur - Admin Senrecolte')
@section('page-title', 'Détails du Producteur')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral-900">{{ $producer->name }}</h2>
            <p class="text-neutral-600 mt-1">Informations détaillées du producteur</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.producers.edit', $producer->id) }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('admin.producers.index') }}" class="bg-neutral-200 text-neutral-700 px-6 py-3 rounded-lg hover:bg-neutral-300 transition-colors">
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Informations personnelles -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Informations personnelles</h3>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Nom complet</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $producer->name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Email</label>
                            <p class="text-neutral-900 mt-1">{{ $producer->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Téléphone</label>
                            <p class="text-neutral-900 mt-1">{{ $producer->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Statut</label>
                            <p class="mt-1">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                    {{ $producer->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $producer->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Inscrit le</label>
                            <p class="text-neutral-900 mt-1">{{ $producer->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Produits du producteur -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Produits ({{ $producer->products->count() }})</h3>
                @if($producer->products->count() > 0)
                    <div class="space-y-3">
                        @foreach($producer->products->take(5) as $product)
                            <div class="flex items-center gap-4 p-3 bg-neutral-50 rounded-lg">
                                <div class="w-16 h-16 bg-neutral-200 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($product->images && count($product->images) > 0)
                                        <img src="{{ $product->images[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-neutral-900">{{ $product->name }}</p>
                                    <p class="text-sm text-neutral-600">{{ $product->category->name ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-primary-600">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                                    <span class="text-xs px-2 py-1 rounded-full
                                        @if($product->status == 'published') bg-green-100 text-green-700
                                        @elseif($product->status == 'pending') bg-yellow-100 text-yellow-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        {{ ucfirst($product->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($producer->products->count() > 5)
                        <a href="{{ route('admin.products.index', ['producer' => $producer->id]) }}" class="block text-center mt-4 text-primary-600 hover:text-primary-700 font-medium">
                            Voir tous les produits ({{ $producer->products->count() }})
                        </a>
                    @endif
                @else
                    <p class="text-neutral-500 text-center py-8">Aucun produit pour ce producteur</p>
                @endif
            </div>
        </div>

        <!-- Statistiques -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Statistiques</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-primary-50 rounded-lg">
                        <div>
                            <p class="text-sm text-neutral-600">Total produits</p>
                            <p class="text-2xl font-bold text-primary-600">{{ $stats['total_products'] }}</p>
                        </div>
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                        <div>
                            <p class="text-sm text-neutral-600">Produits publiés</p>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['published_products'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-yellow-50 rounded-lg">
                        <div>
                            <p class="text-sm text-neutral-600">En attente</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending_products'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                        <div>
                            <p class="text-sm text-neutral-600">Commandes</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['total_orders'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







