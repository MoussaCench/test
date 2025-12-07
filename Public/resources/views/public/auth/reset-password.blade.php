@extends('public.layouts.app')

@section('title', 'Réinitialiser le mot de passe - Senrecolte')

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
                    <div class="w-16 h-16 bg-primary-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <span class="text-white font-bold text-2xl">S</span>
                    </div>
                @endif
                <h2 class="text-3xl font-display font-bold text-neutral-900 mb-2">Réinitialiser le mot de passe</h2>
                <p class="text-neutral-600">Entrez votre nouveau mot de passe</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="list-disc list-inside text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.password.update') }}" class="space-y-6">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">
                        Email
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ $email }}"
                        required 
                        readonly
                        class="input w-full bg-neutral-100"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-neutral-700 mb-2">
                        Nouveau mot de passe
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        class="input w-full @error('password') border-red-500 @enderror"
                        placeholder="••••••••"
                        autofocus
                    >
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-xs text-blue-800">
                            <span class="font-medium">Requis :</span> Minimum 8 caractères • Majuscules • Chiffres • Caractères spéciaux
                        </p>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-neutral-700 mb-2">
                        Confirmer le mot de passe
                    </label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required 
                        class="input w-full"
                        placeholder="••••••••"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    Réinitialiser le mot de passe
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('public.login') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    Retour à la connexion
                </a>
            </div>
        </div>
    </div>
</div>
@endsection


