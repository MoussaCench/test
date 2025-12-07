@extends('admin.layouts.app')

@section('title', 'Dashboard - Admin Senrecolte')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Produits -->
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-all duration-300 border border-neutral-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Produits</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_products'] }}</p>
                </div>
                <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-green-600 font-semibold">{{ $stats['published_products'] }} publiés</span>
                <span class="text-orange-600 font-semibold">{{ $stats['pending_products'] }} en attente</span>
            </div>
        </div>

        <!-- Total Commandes -->
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-all duration-300 border border-neutral-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Commandes</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-blue-600 font-semibold">{{ $stats['new_orders'] }} nouvelles</span>
            </div>
        </div>

        <!-- Total Utilisateurs -->
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-all duration-300 border border-neutral-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Total Utilisateurs</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_users'] }}</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-blue-600 font-semibold">{{ $stats['total_customers'] }} clients</span>
                <span class="text-primary-600 font-semibold">{{ $stats['total_producers'] }} producteurs</span>
            </div>
        </div>

        <!-- Total Catégories -->
        <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition-all duration-300 border border-neutral-200 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-sm text-neutral-600 mb-1">Catégories</p>
                    <p class="text-3xl font-bold text-neutral-900">{{ $stats['total_categories'] }}</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Commandes récentes et Produits récents -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Commandes récentes -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-neutral-900">Commandes récentes</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                    Voir tout →
                </a>
            </div>
            <div class="space-y-4">
                @forelse($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="block p-4 bg-neutral-50 rounded-lg hover:bg-neutral-100 transition-all duration-200 group border border-transparent hover:border-primary-200">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <p class="font-semibold text-neutral-900 group-hover:text-primary-600 transition-colors">
                                        {{ $order->order_number }}
                                    </p>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        @if($order->status == 'new') bg-blue-100 text-blue-700
                                        @elseif($order->status == 'confirmed') bg-yellow-100 text-yellow-700
                                        @elseif($order->status == 'preparing') bg-orange-100 text-orange-700
                                        @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                        @elseif($order->status == 'cancelled') bg-red-100 text-red-700
                                        @else bg-neutral-100 text-neutral-700
                                        @endif">
                                        @if($order->status == 'new') Nouvelle
                                        @elseif($order->status == 'confirmed') Confirmée
                                        @elseif($order->status == 'preparing') En préparation
                                        @elseif($order->status == 'delivered') Livrée
                                        @elseif($order->status == 'cancelled') Annulée
                                        @else {{ ucfirst($order->status) }}
                                        @endif
                                    </span>
                                </div>
                                <p class="text-sm text-neutral-600 mb-1">
                                    @if($order->customer_name)
                                        {{ $order->customer_name }}
                                    @elseif($order->client)
                                        {{ $order->client->name }}
                                    @else
                                        Client anonyme
                                    @endif
                                </p>
                                <p class="text-xs text-neutral-500">
                                    {{ $order->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-lg text-neutral-900">
                                    {{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA
                                </p>
                                @if($order->orderItems && $order->orderItems->count() > 0)
                                    <p class="text-xs text-neutral-500 mt-1">
                                        {{ $order->orderItems->count() }} article{{ $order->orderItems->count() > 1 ? 's' : '' }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-neutral-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <p class="text-neutral-500">Aucune commande récente</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Produits en attente -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-neutral-900">Produits en attente</h2>
                <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                    Voir tout →
                </a>
            </div>
            <div class="space-y-4">
                @forelse($pendingProducts as $product)
                    <a href="{{ route('admin.products.show', $product->id) }}" class="block p-4 bg-neutral-50 rounded-lg hover:bg-neutral-100 transition-all duration-200 group border border-transparent hover:border-primary-200">
                        <div class="flex items-center gap-4">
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
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-neutral-900 group-hover:text-primary-600 transition-colors truncate">
                                    {{ $product->name }}
                                </p>
                                <p class="text-sm text-neutral-600 mb-1">
                                    @if($product->producer)
                                        {{ $product->producer->name }}
                                    @endif
                                </p>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-bold text-primary-600">
                                        {{ number_format($product->price, 0, ',', ' ') }} FCFA
                                    </span>
                                    @if($product->category)
                                        <span class="text-xs text-neutral-500 bg-neutral-100 px-2 py-1 rounded">
                                            {{ $product->category->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-700">
                                    En attente
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-neutral-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p class="text-neutral-500">Aucun produit en attente</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
