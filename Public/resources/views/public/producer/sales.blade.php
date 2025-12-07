@extends('public.layouts.app')

@section('title', 'Historique des ventes - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-display font-bold text-neutral-900">Historique des ventes</h1>
            <a href="{{ route('public.producer.dashboard') }}" class="text-primary-600 hover:text-primary-700 font-medium">← Retour au dashboard</a>
        </div>

        @if($sales->count() > 0)
            <div class="bg-white rounded-xl shadow-soft overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Produit</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Quantité</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Prix unitaire</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Total</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Commande</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-neutral-700">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            @foreach($sales as $sale)
                                <tr class="hover:bg-neutral-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($sale->product && $sale->product->images && is_array($sale->product->images) && count($sale->product->images) > 0 && !empty($sale->product->images[0]))
                                                <img src="{{ $sale->product->images[0] }}" alt="{{ $sale->product->name }}" class="w-12 h-12 object-cover rounded-lg" onerror="this.style.display='none';">
                                            @endif
                                            <div>
                                                <p class="font-semibold text-neutral-900">{{ $sale->product->name ?? 'Produit supprimé' }}</p>
                                                <p class="text-xs text-neutral-500">{{ $sale->product->category->name ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-neutral-700">{{ $sale->quantity }}</td>
                                    <td class="px-6 py-4 text-neutral-700">{{ number_format($sale->price ?? $sale->product->price ?? 0, 0, ',', ' ') }} FCFA</td>
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-primary-600">
                                            {{ number_format(($sale->price ?? $sale->product->price ?? 0) * $sale->quantity, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('public.producer.order.show', $sale->order->id) }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">
                                            {{ $sale->order->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-neutral-600">
                                        {{ $sale->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $sales->links() }}
            </div>

            <!-- Statistiques -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h3 class="text-sm text-neutral-600 mb-2">Total ventes</h3>
                    <p class="text-3xl font-bold text-primary-600">
                        {{ number_format($sales->sum(function($sale) { return ($sale->price ?? $sale->product->price ?? 0) * $sale->quantity; }), 0, ',', ' ') }} FCFA
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h3 class="text-sm text-neutral-600 mb-2">Articles vendus</h3>
                    <p class="text-3xl font-bold text-green-600">{{ $sales->sum('quantity') }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-soft p-6">
                    <h3 class="text-sm text-neutral-600 mb-2">Commandes</h3>
                    <p class="text-3xl font-bold text-blue-600">{{ $sales->pluck('order_id')->unique()->count() }}</p>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-soft p-12 text-center">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucune vente</h3>
                <p class="text-neutral-600">Vous n'avez pas encore de ventes enregistrées.</p>
            </div>
        @endif
    </div>
</div>
@endsection






