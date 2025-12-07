@extends('admin.layouts.app')

@section('title', 'Commandes - Admin Senrecolte')
@section('page-title', 'Gestion des Commandes')

@section('content')
<div class="space-y-6">
    <!-- Barre de recherche et filtres -->
    <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
        <form method="GET" action="{{ route('admin.orders.index') }}" id="search-form" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Recherche -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="N° commande, client, email, téléphone..." autocomplete="off" class="w-full pl-10 pr-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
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
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Nouvelle</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                        <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>En préparation</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>

                <!-- Filtre date -->
                <div>
                    <label class="block text-sm font-medium text-neutral-700 mb-2">Date</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                </div>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                    Filtrer
                </button>
                <a href="{{ route('admin.orders.index') }}" class="px-6 py-2.5 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-all duration-200 font-medium">
                    Réinitialiser
                </a>
            </div>
        </form>
    </div>

    <!-- Liste des commandes -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-neutral-200" id="results-container">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">N° Commande</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Client</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Articles</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Total</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Statut</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Date</th>
                            <th class="px-6 py-4 text-right text-sm font-semibold text-neutral-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($orders as $order)
                            <tr class="hover:bg-neutral-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-neutral-900">{{ $order->order_number }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-neutral-900">{{ $order->customer_name ?? $order->client->name ?? 'N/A' }}</p>
                                        <p class="text-sm text-neutral-500">{{ $order->customer_email ?? $order->client->email ?? 'N/A' }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-neutral-700">
                                    {{ $order->orderItems->count() }} article(s)
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-primary-600">
                                        {{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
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
                                </td>
                                <td class="px-6 py-4 text-sm text-neutral-600">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Voir détails">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

            <div class="px-6 py-4 border-t border-neutral-200" id="pagination-container">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucune commande</h3>
                <p class="text-neutral-600">Aucune commande ne correspond à vos critères de recherche.</p>
            </div>
        @endif
    </div>
</div>

@endsection
