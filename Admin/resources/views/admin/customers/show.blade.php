@extends('admin.layouts.app')

@section('title', 'Détails Client - Admin Senrecolte')
@section('page-title', 'Détails du Client')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral-900">{{ $customer->name }}</h2>
            <p class="text-neutral-600 mt-1">Informations détaillées du client</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.customers.edit', $customer->id) }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors">Modifier</a>
            <a href="{{ route('admin.customers.index') }}" class="bg-neutral-200 text-neutral-700 px-6 py-3 rounded-lg hover:bg-neutral-300 transition-colors">Retour</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Informations personnelles</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Nom</label>
                        <p class="text-neutral-900 font-semibold mt-1">{{ $customer->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Email</label>
                        <p class="text-neutral-900 mt-1">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Téléphone</label>
                        <p class="text-neutral-900 mt-1">{{ $customer->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-neutral-600">Statut</label>
                        <p class="mt-1">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $customer->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $customer->is_active ? 'Actif' : 'Inactif' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Commandes ({{ $customer->orders->count() }})</h3>
                @if($customer->orders->count() > 0)
                    <div class="space-y-3">
                        @foreach($customer->orders->take(5) as $order)
                            <div class="flex items-center justify-between p-3 bg-neutral-50 rounded-lg">
                                <div>
                                    <p class="font-semibold text-neutral-900">{{ $order->order_number }}</p>
                                    <p class="text-sm text-neutral-600">{{ $order->created_at->format('d/m/Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-primary-600">{{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA</p>
                                    <span class="text-xs px-2 py-1 rounded-full {{ $order->status == 'delivered' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($order->status) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-neutral-500 text-center py-8">Aucune commande</p>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Statistiques</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-primary-50 rounded-lg">
                        <p class="text-sm text-neutral-600">Total commandes</p>
                        <p class="text-2xl font-bold text-primary-600">{{ $stats['total_orders'] }}</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg">
                        <p class="text-sm text-neutral-600">Total dépensé</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($stats['total_spent'], 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







