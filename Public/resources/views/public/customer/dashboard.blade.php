@extends('public.layouts.app')

@section('title', 'Mon espace - ' . ($siteName ?? 'Senrecolte'))

@section('content')
<div class="min-h-screen bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="mb-8">
            <h1 class="text-3xl font-display font-bold text-neutral-900 mb-2">Mon espace client</h1>
            <p class="text-neutral-600">Bienvenue, {{ auth()->user()->name }} !</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6 mb-6 sm:mb-8">
            <div class="bg-white rounded-lg sm:rounded-xl shadow-soft p-3 sm:p-4 md:p-6 border border-neutral-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xs sm:text-sm text-neutral-600 mb-1 sm:mb-2 truncate">Total commandes</h3>
                        <p class="text-xl sm:text-2xl md:text-3xl font-bold text-primary-600">{{ isset($allOrders) ? $allOrders->count() : ($orders ? $orders->count() : 0) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg sm:rounded-xl shadow-soft p-3 sm:p-4 md:p-6 border border-neutral-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xs sm:text-sm text-neutral-600 mb-1 sm:mb-2 truncate">En attente</h3>
                        <p class="text-xl sm:text-2xl md:text-3xl font-bold text-blue-600">{{ isset($allOrders) ? $allOrders->where('status', 'new')->count() : ($orders ? $orders->where('status', 'new')->count() : 0) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg sm:rounded-xl shadow-soft p-3 sm:p-4 md:p-6 border border-neutral-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xs sm:text-sm text-neutral-600 mb-1 sm:mb-2 truncate">En cours</h3>
                        <p class="text-xl sm:text-2xl md:text-3xl font-bold text-orange-600">{{ isset($allOrders) ? $allOrders->whereIn('status', ['confirmed', 'preparing'])->count() : ($orders ? $orders->whereIn('status', ['confirmed', 'preparing'])->count() : 0) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-orange-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg sm:rounded-xl shadow-soft p-3 sm:p-4 md:p-6 border border-neutral-200 hover:shadow-md transition-all duration-200">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-xs sm:text-sm text-neutral-600 mb-1 sm:mb-2 truncate">Livrées</h3>
                        <p class="text-xl sm:text-2xl md:text-3xl font-bold text-green-600">{{ isset($allOrders) ? $allOrders->where('status', 'delivered')->count() : ($orders ? $orders->where('status', 'delivered')->count() : 0) }}</p>
                    </div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-soft p-6 border border-neutral-200">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-neutral-900">Mes commandes récentes</h2>
                <a href="{{ route('public.customer.orders') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-1">
                    Voir tout
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            @if($orders && $orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <a href="{{ route('public.customer.order.show', $order->id) }}" class="block p-4 border border-neutral-200 rounded-lg hover:border-primary-300 hover:shadow-md transition-all duration-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <p class="font-semibold text-neutral-900">Commande {{ $order->order_number }}</p>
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
                                    <p class="text-sm text-neutral-600">
                                        @if($order->orderItems && $order->orderItems->count() > 0)
                                            {{ $order->orderItems->count() }} article(s) • 
                                        @endif
                                        Passée le {{ $order->created_at->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                                <div class="text-right sm:text-left sm:text-right">
                                    <p class="font-bold text-primary-600 text-lg">{{ number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') }} FCFA</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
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


