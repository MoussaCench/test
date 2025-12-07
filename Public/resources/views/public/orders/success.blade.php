@extends('public.layouts.app')

@section('title', 'Commande confirmée - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center">
            <div class="bg-white rounded-xl shadow-soft p-12">
                <!-- Icône de succès -->
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>

                <h1 class="text-3xl font-display font-bold text-neutral-900 mb-4">Commande confirmée !</h1>
                <p class="text-lg text-neutral-600 mb-2">Votre commande <strong>{{ $order->order_number }}</strong> a été passée avec succès.</p>
                @if($order->customer_email)
                    <p class="text-neutral-600 mb-8">
                        @auth
                            Un email de confirmation vous a été envoyé à <strong>{{ $order->customer_email }}</strong>
                        @else
                            Un email de confirmation a été envoyé à <strong>{{ $order->customer_email }}</strong>
                        @endauth
                    </p>
                @endif

                <!-- Détails de la commande -->
                <div class="bg-neutral-50 rounded-lg p-6 mb-8 text-left">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-neutral-600">Total de la commande</span>
                        <span class="text-2xl font-bold text-primary-600">{{ number_format($order->total_amount ?? $order->total, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-neutral-600">Articles</span>
                        <span class="font-semibold">{{ $order->orderItems->count() }} article(s)</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-neutral-600">Statut</span>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            Validée
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        @if(auth()->user()->isCustomer() && $order->client_id == auth()->id())
                            <a href="{{ route('public.customer.order.show', $order->id) }}" class="btn btn-primary">
                                Voir les détails de la commande
                            </a>
                        @endif
                    @else
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg mb-4">
                            <p class="text-sm text-blue-700">
                                <a href="{{ route('public.login') }}" class="font-semibold underline hover:text-blue-900">Connectez-vous</a> 
                                pour suivre vos commandes et garder les traces de vos achats.
                            </p>
                        </div>
                    @endauth
                    <a href="{{ route('public.products.index') }}" class="btn btn-outline">
                        Continuer mes achats
                    </a>
                </div>

                <!-- Informations -->
                <div class="mt-8 pt-8 border-t border-neutral-200">
                    <p class="text-sm text-neutral-600 mb-2">
                        <strong>Prochaines étapes :</strong>
                    </p>
                    <ul class="text-sm text-neutral-600 space-y-1 text-left max-w-md mx-auto">
                        @if($order->customer_email)
                            <li>✓ Vous recevrez un email de confirmation</li>
                        @endif
                        <li>✓ Nous préparerons votre commande</li>
                        <li>✓ Vous serez contacté pour la livraison</li>
                        <li>✓ Paiement à la livraison</li>
                    </ul>
                    @guest
                        <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                            <p class="text-xs text-blue-700 text-center">
                                <a href="{{ route('public.login') }}" class="font-semibold underline hover:text-blue-900">Connectez-vous</a> 
                                pour suivre vos commandes et garder les traces de vos achats.
                            </p>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection






