@extends('public.layouts.app')

@section('title', 'Inscription - Senrecolte')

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
                <h2 class="text-3xl font-display font-bold text-neutral-900 mb-2">Inscription</h2>
                <p class="text-neutral-600">Créez votre compte</p>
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

            <form method="POST" action="{{ route('public.register.post') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">
                        Nom complet
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        required 
                        class="input w-full @error('name') border-red-500 @enderror"
                        placeholder="Votre nom"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">
                        Email *
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required 
                        class="input w-full @error('email') border-red-500 @enderror"
                        placeholder="votre@email.com"
                    >
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-neutral-700 mb-2">
                        Téléphone *
                    </label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone') }}"
                        required 
                        class="input w-full @error('phone') border-red-500 @enderror"
                        placeholder="+221 XX XXX XX XX"
                    >
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-neutral-700 mb-2">
                        Type de compte
                    </label>
                    <select 
                        id="role" 
                        name="role" 
                        required 
                        class="input w-full @error('role') border-red-500 @enderror"
                    >
                        <option value="">Sélectionnez un type</option>
                        <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Client (Acheteur)</option>
                        <option value="producer" {{ old('role') == 'producer' ? 'selected' : '' }}>Producteur (Vendeur)</option>
                    </select>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-neutral-700 mb-2">
                        Mot de passe
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        class="input w-full @error('password') border-red-500 @enderror"
                        placeholder="••••••••"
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
                    S'inscrire
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-neutral-600">
                    Déjà un compte ? 
                    <a href="{{ route('public.login') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                        Se connecter
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

