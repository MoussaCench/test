@extends('public.layouts.app')

@section('title', 'Connexion - Senrecolte')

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
                <h2 class="text-3xl font-display font-bold text-neutral-900 mb-2">Connexion</h2>
                <p class="text-neutral-600">Connectez-vous à votre compte</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="list-disc list-inside text-red-700 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.login.post') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">
                        Email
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
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            id="remember" 
                            name="remember" 
                            type="checkbox" 
                            class="w-4 h-4 text-primary-600 border-neutral-300 rounded focus:ring-primary-500"
                        >
                        <label for="remember" class="ml-2 block text-sm text-neutral-700">
                            Se souvenir de moi
                        </label>
                    </div>
                    <a href="{{ route('public.password.request') }}" class="text-sm text-primary-600 hover:text-primary-700">
                        Mot de passe oublié ?
                    </a>
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    Se connecter
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-neutral-600">
                    Pas encore de compte ? 
                    <a href="{{ route('public.register') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                        Créer un compte
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

