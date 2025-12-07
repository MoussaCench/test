@extends('public.layouts.app')

@section('title', 'Devenir Producteur - Senrecolte')

@section('content')
<div class="bg-gradient-to-b from-white to-neutral-50 py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- En-tête -->
            <div class="text-center mb-16 fade-in-up">
                <h1 class="text-4xl md:text-5xl font-display font-bold text-neutral-900 mb-6">
                    Rejoignez <span class="text-primary-600">Senrecolte</span>
                </h1>
                <p class="text-xl text-neutral-700 leading-relaxed mb-4">
                    Rejoignez Senrecolte et vendez vos produits partout au Sénégal.
                </p>
                <p class="text-lg text-neutral-600 mb-8">
                    Nous vous aidons à élargir votre marché et à toucher de nouveaux clients.
                </p>
                <a href="{{ route('public.register') }}" class="btn btn-primary text-lg px-10 py-4 inline-block transform hover:scale-105">
                    S'inscrire comme Producteur
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

