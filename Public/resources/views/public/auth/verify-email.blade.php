@extends('public.layouts.app')

@section('title', 'Vérifier votre email - Senrecolte')

@section('content')
<div class="min-h-screen bg-neutral-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
        <div class="bg-white rounded-xl shadow-soft p-8">
            <div class="text-center mb-8">
                @if($logo)
                    <div class="mb-6 flex justify-center">
                        <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-16 w-auto object-contain">
                    </div>
                @else
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <h2 class="text-3xl font-display font-bold text-neutral-900 mb-2">Vérifiez votre email</h2>
                <p class="text-neutral-600">Avant de continuer, veuillez vérifier votre email pour un lien de vérification.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <p class="text-sm text-neutral-600 mb-4">
                    Un email de vérification a été envoyé à votre adresse email. Veuillez consulter votre boîte de réception et votre dossier spam.
                </p>
                <p class="text-sm text-neutral-500">
                    Si vous ne recevez pas l'email, vérifiez que l'adresse email utilisée lors de l'inscription est correcte.
                </p>
            </div>

            <div class="mt-6 text-center">
                <form method="POST" action="{{ route('public.logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-neutral-600 hover:text-neutral-900">
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


