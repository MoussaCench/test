@extends('public.layouts.app')

@section('title', 'Mes commandes - Senrecolte')

@section('content')
<div class="min-h-screen bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-display font-bold text-neutral-900 mb-2">Mes commandes</h1>
                <p class="text-neutral-600">Consultez l'historique de toutes vos commandes</p>
            </div>
            <a href="{{ route('public.customer.dashboard') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Retour au dashboard
            </a>
        </div>

        <!-- Formulaire de recherche et filtrage -->
        <div class="bg-white rounded-lg shadow-sm border border-neutral-200 p-6 mb-6">
            <form id="customer-orders-search-form" action="{{ route('public.customer.orders') }}" method="GET" class="space-y-4" onsubmit="return false;">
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
                                placeholder="Numéro de commande..."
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
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Validée</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                            <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>En préparation</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                        </select>
                    </div>
                    
                    <!-- Filtre par date -->
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-neutral-700 mb-2">Date (du)</label>
                        <input 
                            type="date" 
                            name="date_from" 
                            id="date_from"
                            value="{{ request('date_from') }}"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        >
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-3"></div>
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-neutral-700 mb-2">Date (au)</label>
                        <input 
                            type="date" 
                            name="date_to" 
                            id="date_to"
                            value="{{ request('date_to') }}"
                            class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                        >
                    </div>
                </div>
            </form>
        </div>

        <div id="orders-list-container">
        @if($orders && $orders->count() > 0)
            <div class="space-y-3 sm:space-y-4">
                @foreach($orders as $order)
                    <a href="{{ route('public.customer.order.show', $order->id) }}" class="block bg-white rounded-lg sm:rounded-xl shadow-soft p-4 sm:p-6 hover:shadow-lg transition-all duration-200 border border-neutral-200 hover:border-primary-300">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-semibold text-neutral-900">Commande {{ $order->order_number }}</h3>
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                        @if($order->status == 'new') bg-blue-100 text-blue-700
                                        @elseif($order->status == 'confirmed') bg-yellow-100 text-yellow-700
                                        @elseif($order->status == 'preparing') bg-orange-100 text-orange-700
                                        @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                        @else bg-red-100 text-red-700
                                        @endif">
                                        @if($order->status == 'new') Validée
                                        @elseif($order->status == 'confirmed') Confirmée
                                        @elseif($order->status == 'preparing') En préparation
                                        @elseif($order->status == 'delivered') Livrée
                                        @else {{ ucfirst($order->status) }}
                                        @endif
                                    </span>
                                </div>
                                <p class="text-sm text-neutral-600 mb-2">
                                    @if($order->orderItems && $order->orderItems->count() > 0)
                                        <span class="font-medium">{{ $order->orderItems->count() }}</span> article(s) • 
                                    @endif
                                    Passée le {{ $order->created_at->format('d/m/Y à H:i') }}
                                </p>
                                @if($order->shipping_address)
                                    <p class="text-sm text-neutral-600">
                                        📍 {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['region'] ?? '' }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold text-primary-600 mb-2">{{ number_format($order->total_amount ?? $order->total, 0, ',', ' ') }} FCFA</p>
                                <p class="text-sm text-neutral-500">Paiement: {{ $order->payment_method == 'cod' ? 'À la livraison' : ucfirst($order->payment_method) }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-soft p-12 text-center">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucune commande</h3>
                <p class="text-neutral-600 mb-6">Vous n'avez pas encore passé de commande.</p>
                <a href="{{ route('public.products.index') }}" class="btn btn-primary inline-block">Découvrir nos produits</a>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection

