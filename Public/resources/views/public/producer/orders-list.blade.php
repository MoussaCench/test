@if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
            <a href="{{ route('public.producer.order.show', $order->id) }}" class="block bg-white rounded-xl shadow-soft p-6 hover:shadow-lg transition-all border border-neutral-200 hover:border-primary-300">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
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
                                @if($order->status == 'new') Nouvelle
                                @elseif($order->status == 'confirmed') Confirmée
                                @elseif($order->status == 'preparing') En préparation
                                @elseif($order->status == 'delivered') Livrée
                                @else {{ ucfirst($order->status) }}
                                @endif
                            </span>
                        </div>
                        <p class="text-sm text-neutral-600 mb-2">
                            <span class="font-medium">{{ $order->orderItems->count() }}</span> article(s) de vos produits • 
                            Le {{ $order->created_at->format('d/m/Y à H:i') }}
                        </p>
                        <p class="text-sm text-neutral-600">
                            Client: <span class="font-medium">{{ $order->customer_name ?? $order->client->name ?? 'N/A' }}</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-primary-600 mb-2">
                            {{ number_format($order->orderItems->sum(function($item) { return ($item->price ?? $item->product->price ?? 0) * $item->quantity; }), 0, ',', ' ') }} FCFA
                        </p>
                        <p class="text-sm text-neutral-500">Vos produits</p>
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
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucune commande trouvée</h3>
        <p class="text-neutral-600">Aucune commande ne correspond à vos critères de recherche.</p>
    </div>
@endif




