@extends('admin.layouts.app')

@section('title', 'Détails Commande - Admin Senrecolte')
@section('page-title', 'Détails de la Commande')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral-900">Commande {{ $order->order_number }}</h2>
            <p class="text-neutral-600 mt-1">Informations détaillées de la commande</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="bg-neutral-200 text-neutral-700 px-6 py-3 rounded-lg hover:bg-neutral-300 transition-colors">
            Retour
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informations principales -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Articles -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Articles commandés</h3>
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                        <div class="flex items-center gap-4 p-4 bg-neutral-50 rounded-lg">
                            <div class="w-20 h-20 bg-neutral-200 rounded-lg overflow-hidden flex-shrink-0">
                                @if($item->product && $item->product->image_urls && count($item->product->image_urls) > 0)
                                    <img src="{{ $item->product->image_urls[0] }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @elseif($item->product && $item->product->images && count($item->product->images) > 0)
                                    @php
                                        $firstImage = $item->product->images[0];
                                        $imageUrl = filter_var($firstImage, FILTER_VALIDATE_URL) ? $firstImage : (str_starts_with($firstImage, '/storage/') ? asset($firstImage) : (env('PUBLIC_APP_URL', 'http://127.0.0.1:8000') . '/storage/' . ltrim($firstImage, '/')));
                                    @endphp
                                    <img src="{{ $imageUrl }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-neutral-900">{{ $item->product->name ?? 'Produit supprimé' }}</p>
                                <p class="text-sm text-neutral-600">{{ $item->product->category->name ?? 'N/A' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-neutral-600">Qté: {{ $item->quantity }}</p>
                                <p class="font-bold text-primary-600">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Informations client -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Informations client</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Nom</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $order->customer_name ?? $order->client->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Email</label>
                        <p class="text-neutral-900 mt-1">{{ $order->customer_email ?? $order->client->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Téléphone</label>
                        <p class="text-neutral-900 mt-1">{{ $order->customer_phone ?? $order->client->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Méthode de paiement</label>
                        <p class="text-neutral-900 mt-1">{{ ucfirst($order->payment_method ?? 'N/A') }}</p>
                    </div>
                </div>
                @if($order->shipping_address)
                    <div class="mt-4">
                        <label class="text-sm font-medium text-neutral-600">Adresse de livraison</label>
                        <p class="text-neutral-900 mt-1">
                            @if(is_array($order->shipping_address))
                                {{ $order->shipping_address['address'] ?? '' }}, {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['region'] ?? '' }}
                            @else
                                {{ $order->shipping_address }}
                            @endif
                        </p>
                    </div>
                @endif
                @if($order->customer_address)
                    <div class="mt-4">
                        <label class="text-sm font-medium text-neutral-600">Adresse client</label>
                        <p class="text-neutral-900 mt-1">{{ $order->customer_address }}</p>
                    </div>
                @endif
                @if($order->notes)
                    <div class="mt-4">
                        <label class="text-sm font-medium text-neutral-600">Notes</label>
                        <p class="text-neutral-900 mt-1">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statut -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Statut de la commande</h3>
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="new" {{ $order->status == 'new' ? 'selected' : '' }}>Nouvelle</option>
                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                        <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>En préparation</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                    </select>
                    <button type="submit" class="w-full bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                        Mettre à jour
                    </button>
                </form>
            </div>

            <!-- Résumé -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Résumé</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-neutral-600">Sous-total</span>
                        <span class="font-semibold">{{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-neutral-200">
                        <span class="text-lg font-semibold text-neutral-900">Total</span>
                        <span class="text-lg font-bold text-primary-600">{{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>

            <!-- Dates -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Dates</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <label class="text-neutral-600">Créée le</label>
                        <p class="text-neutral-900 font-medium mt-1">{{ $order->created_at->format('d/m/Y à H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-neutral-600">Modifiée le</label>
                        <p class="text-neutral-900 font-medium mt-1">{{ $order->updated_at->format('d/m/Y à H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




