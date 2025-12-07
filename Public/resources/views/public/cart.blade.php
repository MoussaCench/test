@extends('public.layouts.app')

@section('title', 'Panier - Senrecolte')

@section('content')
    <div class="bg-neutral-50 min-h-screen py-8">
        <div class="container mx-auto px-4">
            <div class="mb-8 animate-fade-in">
                <h1 class="text-3xl md:text-4xl font-display font-bold text-neutral-900 mb-2">
                    Mon Panier
                </h1>
                <p class="text-neutral-600">
                    Vérifiez vos articles avant de passer commande
                </p>
            </div>

            @livewire(\App\Http\Livewire\Public\Cart::class)
        </div>
    </div>
@endsection

