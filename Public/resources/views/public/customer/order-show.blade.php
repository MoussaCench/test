@extends('public.layouts.app')

@section('title', 'Détails de la commande - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('public.customer.orders') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Retour aux commandes
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Détails de la commande -->
            <div class="lg:col-span-2 space-y-6">
                <!-- En-tête -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-neutral-900 mb-2">Commande {{ $order->order_number }}</h1>
                            <p class="text-sm text-neutral-600">Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold 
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
                </div>

                <!-- Articles -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-6">Articles commandés</h2>
                    <div class="space-y-4">
                        @foreach($order->orderItems as $item)
                            <div class="flex gap-4 pb-4 border-b border-neutral-200 last:border-0">
                                @if($item->product && $item->product->images && count($item->product->images) > 0)
                                    <img src="{{ $item->product->images[0] }}" alt="{{ $item->product->name }}" class="w-32 h-32 md:w-40 md:h-40 object-cover rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                                @else
                                    <div class="w-32 h-32 md:w-40 md:h-40 bg-gradient-to-br from-primary-100 to-primary-200 rounded-xl flex items-center justify-center shadow-md">
                                        <svg class="w-12 h-12 md:w-16 md:h-16 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h3 class="font-semibold text-neutral-900 mb-1">{{ $item->product->name ?? 'Produit supprimé' }}</h3>
                                    @if($item->product)
                                        <p class="text-sm text-neutral-600">{{ $item->product->category->name ?? '' }}</p>
                                        <p class="text-sm text-neutral-600">Producteur: {{ $item->product->producer->name ?? '' }}</p>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-neutral-900">× {{ $item->quantity }}</p>
                                    <p class="text-sm text-neutral-600">{{ number_format($item->price ?? $item->product->price ?? 0, 0, ',', ' ') }} FCFA / unité</p>
                                    <p class="font-bold text-primary-600 mt-1">{{ number_format(($item->price ?? $item->product->price ?? 0) * $item->quantity, 0, ',', ' ') }} FCFA</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Informations de livraison -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Informations de livraison</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Nom complet</label>
                            <p class="text-neutral-900 font-semibold mt-1">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Email</label>
                            <p class="text-neutral-900 mt-1">{{ $order->customer_email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Téléphone</label>
                            <p class="text-neutral-900 mt-1">{{ $order->customer_phone }}</p>
                        </div>
                        @if($order->customer_address)
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Adresse client</label>
                            <p class="text-neutral-900 mt-1">{{ $order->customer_address }}</p>
                        </div>
                        @endif
                        @if($order->shipping_address)
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Adresse de livraison</label>
                            <p class="text-neutral-900 mt-1">
                                @if(is_array($order->shipping_address))
                                    <span class="block">📍 {{ $order->shipping_address['address'] ?? '' }}</span>
                                    <span class="block text-sm text-neutral-600 mt-1">{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['region'] ?? '' }}</span>
                                @else
                                    {{ $order->shipping_address }}
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Notes -->
                @if($order->notes)
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-2">Notes</h2>
                    <p class="text-neutral-700">{{ $order->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Résumé -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-soft p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Résumé</h2>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-600">Sous-total</span>
                            <span class="font-semibold">{{ number_format($order->total_amount ?? $order->total, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-600">Livraison</span>
                            <span class="font-semibold">Gratuite</span>
                        </div>
                    </div>
                    <div class="border-t border-neutral-200 pt-4">
                        <div class="flex justify-between text-lg font-bold text-neutral-900 mb-4">
                            <span>Total</span>
                            <span>{{ number_format($order->total_amount ?? $order->total, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <p class="text-sm text-neutral-600">Paiement: {{ $order->payment_method == 'cod' ? 'À la livraison' : ucfirst($order->payment_method) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




