@extends('public.layouts.app')

@section('title', 'Mon profil - Senrecolte')

@section('content')
<div class="min-h-screen bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('public.customer.dashboard') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Retour au dashboard
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-soft p-8 border border-neutral-200">
                <h1 class="text-3xl font-display font-bold text-neutral-900 mb-8">Mon profil</h1>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('public.customer.profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nom complet *</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="input w-full @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="input w-full @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-neutral-700 mb-2">Téléphone *</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required class="input w-full @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-2">Rôle</label>
                            <input type="text" value="{{ $user->role == 'customer' ? 'Client' : ($user->role == 'producer' ? 'Producteur' : 'Admin') }}" disabled class="input w-full bg-neutral-100">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Email vérifié</label>
                        <div class="flex items-center gap-2">
                            @if($user->hasVerifiedEmail())
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                    Vérifié
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                                    Non vérifié
                                </span>
                                <p class="text-sm text-neutral-600 mt-2">
                                    Consultez votre boîte de réception et votre dossier spam pour trouver l'email de vérification.
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="btn btn-primary flex-1">Enregistrer les modifications</button>
                        <a href="{{ route('public.customer.dashboard') }}" class="btn btn-outline">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

