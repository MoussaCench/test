@extends('public.layouts.app')

@section('title', 'Contact - Senrecolte')

@section('content')
<div class="bg-gradient-to-b from-white to-neutral-50 py-10 sm:py-12 md:py-16 lg:py-24">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="max-w-4xl mx-auto">
            <!-- En-tête -->
            <div class="text-center mb-8 sm:mb-12 md:mb-16 fade-in-up">
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-neutral-900 mb-4 sm:mb-5 md:mb-6 px-2">
                    Contactez <span class="text-primary-600">Senrecolte</span>
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-neutral-600 px-2">
                    Pour tous renseignements, n'hésitez pas à nous contacter
                </p>
            </div>

            <!-- Formulaire de contact -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-large p-4 sm:p-6 md:p-8 lg:p-12 mb-8 sm:mb-12 fade-in-up" style="animation-delay: 0.1s;">
                <h2 class="text-xl sm:text-2xl font-bold text-neutral-900 mb-4 sm:mb-6">
                    @if(request('type') == 'producer')
                        Devenir Producteur Partenaire
                    @else
                        Envoyez-nous un message
                    @endif
                </h2>
                
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('public.contact.send') }}" class="space-y-4 sm:space-y-6">
                    @csrf
                    <input type="hidden" name="type" value="{{ request('type', 'general') }}">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-neutral-700 mb-2">Nom complet *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-neutral-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        </div>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-neutral-700 mb-2">Téléphone *</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                    </div>
                    
                    @if(request('type') == 'producer')
                        <div>
                            <label for="location" class="block text-sm font-semibold text-neutral-700 mb-2">Localisation (Village/Région) *</label>
                            <input type="text" id="location" name="location" value="{{ old('location') }}" required placeholder="Ex: Village de Thies, Région de Thiès" class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        </div>
                        <div>
                            <label for="products" class="block text-sm font-semibold text-neutral-700 mb-2">Types de produits que vous souhaitez vendre *</label>
                            <input type="text" id="products" name="products" value="{{ old('products') }}" required placeholder="Ex: Mil, maïs, arachides..." class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                        </div>
                    @endif
                    
                    <div>
                        <label for="message" class="block text-sm font-semibold text-neutral-700 mb-2">Message *</label>
                        <textarea id="message" name="message" rows="6" required class="w-full px-4 py-3 border border-neutral-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">{{ old('message') }}</textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary text-base sm:text-lg px-6 sm:px-10 py-3 sm:py-4 w-full sm:w-auto">
                        Envoyer le message
                    </button>
                </form>
            </div>

            <!-- Informations de contact -->
            <div class="bg-white rounded-2xl shadow-large p-8 md:p-12 mb-12 fade-in-up" style="animation-delay: 0.2s;">
                <h2 class="text-2xl font-bold text-neutral-900 mb-6">Autres moyens de contact</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- WhatsApp -->
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-neutral-900 mb-2">WhatsApp</h3>
                            <p class="text-neutral-600 mb-3">Contactez-nous directement</p>
                            <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $contactPhone ?? '221XXXXXXXXX') }}" target="_blank" class="text-primary-600 hover:text-primary-700 font-semibold flex items-center gap-2">
                                <span>{{ $contactPhone ?? '+221 [numéro]' }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start space-x-4">
                        <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-neutral-900 mb-2">Email</h3>
                            <p class="text-neutral-600 mb-3">Envoyez-nous un message</p>
                            <a href="mailto:{{ $contactEmail ?? 'contact@senrecolte.com' }}" class="text-primary-600 hover:text-primary-700 font-semibold">
                                {{ $contactEmail ?? 'contact@senrecolte.com' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center fade-in-up" style="animation-delay: 0.2s;">
                <a href="{{ route('public.products.index') }}" class="btn btn-primary text-lg px-10 py-4 inline-block">
                    Voir nos produits
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

