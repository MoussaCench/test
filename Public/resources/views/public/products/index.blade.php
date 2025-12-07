@extends('public.layouts.app')

@section('title', 'Catalogue - Senrecolte')

@section('content')
    <div class="bg-gradient-to-b from-white to-neutral-50 py-8 sm:py-10 md:py-12 lg:py-16">
        <div class="container mx-auto px-3 sm:px-4">
            <div class="mb-8 sm:mb-10 md:mb-12 fade-in-up text-center md:text-left">
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-neutral-900 mb-3 sm:mb-4">
                    Catalogue des <span class="text-primary-600">Produits</span>
                </h1>
                <p class="text-sm sm:text-base md:text-lg text-neutral-600 max-w-3xl mb-2 px-2 md:px-0">
                    Découvrez nos produits locaux disponibles : Mil, maïs, arachides, bissap, Niébé, produits du terroir…
                </p>
                <p class="text-xs sm:text-sm md:text-base text-neutral-500 max-w-3xl px-2 md:px-0">
                    Un stock fiable, une qualité contrôlée, des prix accessibles.
                </p>
            </div>
            
            <div class="fade-in-up" style="animation-delay: 0.1s; opacity: 0;">
                @livewire(\App\Http\Livewire\Public\ProductList::class)
            </div>
        </div>
    </div>
@endsection

