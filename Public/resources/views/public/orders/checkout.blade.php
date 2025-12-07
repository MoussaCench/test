@extends('public.layouts.app')

@section('title', 'Passer la commande - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-6 sm:py-8 md:py-12">
    <div class="container mx-auto px-4 sm:px-6">
        <h1 class="text-2xl sm:text-3xl font-display font-bold text-neutral-900 mb-6 sm:mb-8">Passer la commande</h1>

        @guest
        <!-- Message pour les utilisateurs non connectés -->
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1">
                    <p class="text-sm font-semibold text-blue-800 mb-1">Commande sans compte</p>
                    <p class="text-sm text-blue-700">
                        Vous pouvez passer votre commande sans créer de compte. Cependant, 
                        <a href="{{ route('public.login') }}" class="font-semibold underline hover:text-blue-900">connectez-vous</a> 
                        pour une expérience plus professionnelle et pour garder les traces de vos commandes.
                    </p>
                </div>
            </div>
        </div>
        @endguest

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
            <!-- Formulaire -->
            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('public.orders.store') }}" class="space-y-4 sm:space-y-6">
                    @csrf

                    <!-- Informations client -->
                    <div class="bg-white rounded-xl shadow-soft p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-semibold text-neutral-900 mb-3 sm:mb-4">Informations de contact</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-medium text-neutral-700 mb-2">Nom complet *</label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ auth()->user()->name ?? old('customer_name') }}" required class="input w-full">
                            </div>
                            <div>
                                <label for="customer_email" class="block text-sm font-medium text-neutral-700 mb-2">Email *</label>
                                <input type="email" id="customer_email" name="customer_email" value="{{ auth()->user()->email ?? old('customer_email') }}" required class="input w-full">
                            </div>
                            <div>
                                <label for="customer_phone" class="block text-sm font-medium text-neutral-700 mb-2">Téléphone *</label>
                                <input type="tel" id="customer_phone" name="customer_phone" value="{{ auth()->user()->phone ?? old('customer_phone') }}" required class="input w-full">
                            </div>
                            <div>
                                <label for="customer_address" class="block text-sm font-medium text-neutral-700 mb-2">Adresse *</label>
                                <input type="text" id="customer_address" name="customer_address" value="{{ old('customer_address') }}" required class="input w-full">
                            </div>
                        </div>
                    </div>

                    <!-- Adresse de livraison -->
                    <div class="bg-white rounded-xl shadow-soft p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-semibold text-neutral-900 mb-3 sm:mb-4">Adresse de livraison</h2>
                        <div class="space-y-3 sm:space-y-4">
                            <div>
                                <label for="delivery_region" class="block text-sm font-medium text-neutral-700 mb-2">Région *</label>
                                <select id="delivery_region" name="delivery_region" required class="input w-full">
                                    <option value="">Sélectionnez une région</option>
                                    <option value="Dakar" {{ old('delivery_region') == 'Dakar' ? 'selected' : '' }}>Dakar</option>
                                    <option value="Regions" {{ old('delivery_region') == 'Regions' ? 'selected' : '' }}>Régions</option>
                                </select>
                            </div>
                            <div>
                                <label for="delivery_city" class="block text-sm font-medium text-neutral-700 mb-2">Ville *</label>
                                <input type="text" id="delivery_city" name="delivery_city" value="{{ old('delivery_city') }}" required class="input w-full" placeholder="Ex: Dakar, Thiès, Saint-Louis...">
                            </div>
                            <div>
                                <label for="delivery_address" class="block text-sm font-medium text-neutral-700 mb-2">Adresse complète *</label>
                                <textarea id="delivery_address" name="delivery_address" rows="3" required class="input w-full">{{ old('delivery_address') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Mode de paiement -->
                    <div class="bg-white rounded-xl shadow-soft p-4 sm:p-6">
                        <h2 class="text-lg sm:text-xl font-semibold text-neutral-900 mb-3 sm:mb-4">Mode de paiement</h2>
                        <div class="space-y-2 sm:space-y-3">
                            <label class="flex items-center p-4 border-2 border-primary-600 rounded-lg cursor-pointer bg-primary-50">
                                <input type="radio" name="payment_method" value="cod" checked class="w-5 h-5 text-primary-600">
                                <div class="ml-3">
                                    <span class="font-semibold text-neutral-900">Paiement à la livraison</span>
                                    <p class="text-sm text-neutral-600">Payez en espèces à la réception de votre commande</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-xl shadow-soft p-4 sm:p-6">
                        <label for="notes" class="block text-sm font-medium text-neutral-700 mb-2">Notes (optionnel)</label>
                        <textarea id="notes" name="notes" rows="3" class="input w-full" placeholder="Instructions spéciales pour la livraison...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                        <a href="{{ route('public.cart') }}" class="btn btn-outline flex-1 text-center">Retour au panier</a>
                        <button type="submit" class="btn btn-primary flex-1">Confirmer la commande</button>
                    </div>
                </form>
            </div>

            <!-- Résumé -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-soft p-4 sm:p-6 sticky top-20 sm:top-24">
                    <h2 class="text-xl font-semibold text-neutral-900 mb-4">Résumé</h2>
                    <div class="space-y-4 mb-6">
                        @foreach($products as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-neutral-600">{{ $item['product']->name }} × {{ $item['quantity'] }}</span>
                                <span class="font-semibold">{{ number_format($item['product']->price * $item['quantity'], 0, ',', ' ') }} FCFA</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-neutral-200 pt-4">
                        <div class="flex justify-between text-lg font-bold text-neutral-900 mb-4">
                            <span>Total</span>
                            <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection







