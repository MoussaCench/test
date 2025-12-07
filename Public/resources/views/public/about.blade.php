@extends('public.layouts.app')

@section('title', 'À propos - Senrecolte')

@section('content')
<div class="bg-gradient-to-b from-white to-neutral-50 py-10 sm:py-12 md:py-16 lg:py-24">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="max-w-4xl mx-auto">
            <!-- En-tête -->
            <div class="text-center mb-8 sm:mb-12 md:mb-16 fade-in-up">
                <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-neutral-900 mb-4 sm:mb-5 md:mb-6 px-2">
                    À propos de <span class="text-primary-600">Senrecolte</span>
                </h1>
            </div>

            <!-- Contenu principal -->
            <div class="bg-white rounded-xl sm:rounded-2xl shadow-large p-4 sm:p-6 md:p-8 lg:p-12 mb-8 sm:mb-10 md:mb-12 fade-in-up" style="animation-delay: 0.1s;">
                <div class="prose prose-lg max-w-none text-center md:text-left">
                    <p class="text-base sm:text-lg md:text-xl text-neutral-700 leading-relaxed mb-6 sm:mb-8">
                        Senrecolte est une plateforme agricole sénégalaise qui connecte les producteurs ruraux et les consommateurs urbains.
                    </p>
                    
                    <div class="bg-primary-50 rounded-xl p-4 sm:p-5 md:p-6 lg:p-8 mb-6 sm:mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-neutral-900 mb-3 sm:mb-4">Notre mission</h2>
                        <p class="text-sm sm:text-base md:text-lg text-neutral-700 leading-relaxed">
                            Valoriser le travail des agriculteurs et faciliter l'accès à des produits locaux de qualité.
                        </p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center fade-in-up" style="animation-delay: 0.2s;">
                <a href="{{ route('public.products.index') }}" class="btn btn-primary text-sm sm:text-base md:text-lg px-6 sm:px-8 md:px-10 py-2.5 sm:py-3 md:py-4 inline-block">
                    Découvrir nos produits
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

