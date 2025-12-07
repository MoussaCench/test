@extends('public.layouts.app')

@section('title', 'Détails de la commande - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
        @endif
        
        @if(session('error'))
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
        @endif
        
        <div class="mb-6">
            <a href="{{ route('public.producer.orders') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Retour aux commandes
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <!-- En-tête -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                        <div>
                            <h1 class="text-2xl font-bold text-neutral-900 mb-2">Commande {{ $order->order_number }}</h1>
                            <p class="text-sm text-neutral-600">Reçue le {{ $order->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold 
                            @if($order->status == 'new') bg-blue-100 text-blue-700
                            @elseif($order->status == 'confirmed') bg-yellow-100 text-yellow-700
                            @elseif($order->status == 'preparing') bg-orange-100 text-orange-700
                            @elseif($order->status == 'delivered') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700
                            @endif">
                            @if($order->status == 'new') Nouvelle
                            @elseif($order->status == 'confirmed') Confirmée
                            @elseif($order->status == 'preparing') En préparation
                            @elseif($order->status == 'delivered') Livrée
                            @else {{ ucfirst($order->status) }}
                            @endif
                        </span>
                    </div>
                </div>

                <!-- Articles de vos produits -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-6">Vos produits dans cette commande</h2>
                    <div class="space-y-4">
                        @foreach($order->orderItems as $item)
                            @if($item->product && $item->product->producer_id == auth()->id())
                                <div class="flex gap-4 pb-4 border-b border-neutral-200 last:border-0">
                                    @if($item->product && $item->product->images && is_array($item->product->images) && count($item->product->images) > 0 && !empty($item->product->images[0]))
                                        <img src="{{ $item->product->images[0] }}" alt="{{ $item->product->name }}" class="w-20 h-20 object-cover rounded-lg" onerror="this.style.display='none';">
                                    @else
                                        <div class="w-20 h-20 bg-neutral-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-neutral-900 mb-1">{{ $item->product->name }}</h3>
                                        <p class="text-sm text-neutral-600">{{ $item->product->category->name ?? '' }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-neutral-900">× {{ $item->quantity }}</p>
                                        <p class="text-sm text-neutral-600">{{ number_format($item->price ?? $item->product->price ?? 0, 0, ',', ' ') }} FCFA / unité</p>
                                        <p class="font-bold text-primary-600 mt-1">{{ number_format(($item->price ?? $item->product->price ?? 0) * $item->quantity, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Informations client -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Informations client</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Nom complet</label>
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
                        @if($order->payment_method)
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Mode de paiement</label>
                            <p class="text-neutral-900 mt-1">{{ $order->payment_method == 'cod' ? 'Paiement à la livraison' : ucfirst($order->payment_method) }}</p>
                        </div>
                        @endif
                        @if($order->notes)
                        <div>
                            <label class="text-sm font-medium text-neutral-600">Notes</label>
                            <p class="text-neutral-900 mt-1">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Résumé et Actions -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Actions -->
                @if($order->status == 'new')
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Actions</h2>
                    <p class="text-sm text-neutral-600 mb-4">Vérifiez les informations du client et confirmez ou rejetez la commande.</p>
                    
                    <div class="space-y-3">
                        <form action="{{ route('public.producer.order.confirm', $order->id) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Confirmer la commande
                            </button>
                        </form>
                        
                        <form action="{{ route('public.producer.order.reject', $order->id) }}" method="POST" id="reject-form" class="w-full">
                            @csrf
                            <div class="mb-3">
                                <label for="reason" class="block text-sm font-medium text-neutral-700 mb-2">Raison du rejet (optionnel)</label>
                                <textarea 
                                    name="reason" 
                                    id="reason" 
                                    rows="3" 
                                    class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"
                                    placeholder="Ex: Informations client incomplètes, adresse invalide..."
                                ></textarea>
                            </div>
                            <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 active:bg-red-800 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center gap-2" style="background-color: #dc2626;" onclick="return confirm('Êtes-vous sûr de vouloir rejeter cette commande ? Le client sera notifié par email.');">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Rejeter la commande
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Actions pour commandes confirmées -->
                @if($order->status == 'confirmed')
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Actions</h2>
                    <p class="text-sm text-neutral-600 mb-4">Mettez à jour le statut de la commande.</p>
                    
                    <form action="{{ route('public.producer.order.update-status', $order->id) }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="status" value="preparing">
                        <button type="submit" class="w-full bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Mettre en préparation
                        </button>
                    </form>
                </div>
                @endif

                <!-- Actions pour commandes en préparation -->
                @if($order->status == 'preparing')
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Actions</h2>
                    <p class="text-sm text-neutral-600 mb-4">Marquez la commande comme livrée une fois la livraison effectuée.</p>
                    
                    <form action="{{ route('public.producer.order.update-status', $order->id) }}" method="POST" class="w-full">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-all duration-200 font-semibold shadow-md hover:shadow-lg transform hover:scale-105 flex items-center justify-center gap-2" onclick="return confirm('Confirmez-vous que la commande a été livrée ? Le client sera notifié par email.');">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Marquer comme livrée
                        </button>
                    </form>
                </div>
                @endif

                <!-- Résumé -->
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Résumé</h2>
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-neutral-600">Total de vos produits</span>
                            <span class="font-semibold">
                                {{ number_format($order->orderItems->where('product.producer_id', auth()->id())->sum(function($item) { return ($item->price ?? $item->product->price ?? 0) * $item->quantity; }), 0, ',', ' ') }} FCFA
                            </span>
                        </div>
                    </div>
                    <div class="border-t border-neutral-200 pt-4">
                        <p class="text-sm text-neutral-600">Paiement: {{ $order->payment_method == 'cod' ? 'À la livraison' : ucfirst($order->payment_method) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection




