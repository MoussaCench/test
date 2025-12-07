@extends('public.layouts.app')

@section('title', 'Mon compte - Senrecolte')

@section('content')
<div class="bg-neutral-50 min-h-screen py-6 md:py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- En-tête -->
        <div class="mb-6 md:mb-8">
            <h1 class="text-2xl md:text-3xl font-display font-bold text-neutral-900 mb-2">
                Mon compte
            </h1>
            <p class="text-neutral-600">
                Gérez vos informations personnelles et votre mot de passe
            </p>
        </div>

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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Menu latéral -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl sm:rounded-2xl shadow-md p-4 sm:p-6 sticky top-20 sm:top-24">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-neutral-200">
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center">
                            <span class="text-primary-600 font-bold text-2xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-neutral-900">{{ $user->name }}</h3>
                            <p class="text-sm text-neutral-600">{{ $user->email }}</p>
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded-full 
                                @if($user->isCustomer()) bg-blue-100 text-blue-700
                                @elseif($user->isProducer()) bg-green-100 text-green-700
                                @else bg-neutral-100 text-neutral-700
                                @endif">
                                @if($user->isCustomer()) Client
                                @elseif($user->isProducer()) Producteur
                                @else Admin
                                @endif
                            </span>
                        </div>
                    </div>
                    <nav class="space-y-2">
                        <a href="#profil" onclick="showSection('profil')" class="block px-4 py-3 rounded-lg bg-primary-50 text-primary-700 font-medium transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Mes informations
                            </div>
                        </a>
                        <a href="#mot-de-passe" onclick="showSection('mot-de-passe')" class="block px-4 py-3 rounded-lg text-neutral-700 hover:bg-neutral-50 font-medium transition-colors">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                Mot de passe
                            </div>
                        </a>
                        @if($user->isCustomer())
                            <a href="{{ route('public.customer.dashboard') }}" class="block px-4 py-3 rounded-lg text-neutral-700 hover:bg-neutral-50 font-medium transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    Mon espace client
                                </div>
                            </a>
                        @elseif($user->isProducer())
                            <a href="{{ route('public.producer.dashboard') }}" class="block px-4 py-3 rounded-lg text-neutral-700 hover:bg-neutral-50 font-medium transition-colors">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    Mon espace producteur
                                </div>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="lg:col-span-2 space-y-4 sm:space-y-6">
                <!-- Section Profil -->
                <div id="section-profil" class="bg-white rounded-xl sm:rounded-2xl shadow-md p-4 sm:p-6 md:p-8">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-neutral-900 mb-4 sm:mb-6 flex items-center gap-2 sm:gap-3">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Mes informations
                    </h2>

                    <form action="{{ route('public.account.profile.update') }}" method="POST" class="space-y-4 sm:space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Nom complet
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name', $user->name) }}"
                                required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Adresse email
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email', $user->email) }}"
                                required
                                {{ !$user->hasVerifiedEmail() ? 'readonly' : '' }}
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all {{ !$user->hasVerifiedEmail() ? 'bg-neutral-100 cursor-not-allowed' : '' }}"
                            >
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if(!$user->hasVerifiedEmail())
                                <p class="mt-1 text-xs text-orange-600 font-medium">
                                    ⚠️ Vous devez d'abord vérifier votre email actuel avant de pouvoir le modifier.
                                </p>
                            @else
                                <p class="mt-1 text-xs text-neutral-500">
                                    Si vous changez votre email, un email de vérification sera envoyé à la nouvelle adresse.
                                </p>
                            @endif
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Numéro de téléphone
                            </label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                value="{{ old('phone', $user->phone) }}"
                                required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            >
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation_profile" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Mot de passe actuel <span class="text-red-600">*</span>
                            </label>
                            <input 
                                type="password" 
                                id="password_confirmation_profile" 
                                name="password_confirmation" 
                                required
                                placeholder="Entrez votre mot de passe pour confirmer"
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            >
                            @error('password_confirmation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-neutral-500">
                                Le mot de passe est requis pour confirmer toute modification.
                            </p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary px-6 py-3">
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Section Mot de passe -->
                <div id="section-mot-de-passe" class="bg-white rounded-2xl shadow-md p-6 md:p-8 hidden">
                    <h2 class="text-xl md:text-2xl font-bold text-neutral-900 mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Modifier le mot de passe
                    </h2>

                    <form action="{{ route('public.account.password.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Mot de passe actuel
                            </label>
                            <input 
                                type="password" 
                                id="current_password" 
                                name="current_password" 
                                required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            >
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Nouveau mot de passe
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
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
                            <label for="password_confirmation" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Confirmer le nouveau mot de passe
                            </label>
                            <input 
                                type="password" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                required
                                class="w-full px-4 py-3 border border-neutral-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                            >
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary px-6 py-3">
                                Modifier le mot de passe
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Section Déconnexion -->
                <div class="bg-white rounded-2xl shadow-md p-6 md:p-8 border border-neutral-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-neutral-900 mb-1">
                                Déconnexion
                            </h2>
                            <p class="text-sm text-neutral-600">
                                Quitter votre session
                            </p>
                        </div>
                        <form method="POST" action="{{ route('public.logout') }}" id="logout-form">
                            @csrf
                            <button 
                                type="submit" 
                                class="group relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 transition-all duration-200 hover:scale-110 active:scale-95 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2" 
                                title="Se déconnecter"
                            >
                                <svg class="w-5 h-5 transition-transform duration-200 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const logoutForm = document.getElementById('logout-form');
                            if (logoutForm) {
                                logoutForm.addEventListener('submit', function(e) {
                                    if (!confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
                                        e.preventDefault();
                                    }
                                });
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showSection(section) {
        // Masquer toutes les sections
        document.getElementById('section-profil').classList.add('hidden');
        document.getElementById('section-mot-de-passe').classList.add('hidden');
        
        // Afficher la section demandée
        document.getElementById('section-' + section).classList.remove('hidden');
        
        // Mettre à jour le menu
        const menuItems = document.querySelectorAll('nav a');
        menuItems.forEach(item => {
            item.classList.remove('bg-primary-50', 'text-primary-700');
            item.classList.add('text-neutral-700', 'hover:bg-neutral-50');
        });
        
        // Mettre en surbrillance l'élément actif
        event.target.closest('a').classList.remove('text-neutral-700', 'hover:bg-neutral-50');
        event.target.closest('a').classList.add('bg-primary-50', 'text-primary-700');
    }
</script>
@endsection

