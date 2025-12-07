@extends('admin.layouts.app')

@section('title', 'Modifier Producteur - Admin Senrecolte')
@section('page-title', 'Modifier Producteur')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.producers.update', $producer->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nom complet *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $producer->name) }}" required autocomplete="off" placeholder="Entrez le nom complet" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700 mb-2">Email *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $producer->email) }}" required autocomplete="off" placeholder="exemple@email.com" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-neutral-700 mb-2">Téléphone *</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $producer->phone) }}" required autocomplete="off" placeholder="771234567" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-neutral-700 mb-2">Nouveau mot de passe</label>
                <input type="password" name="password" id="password" minlength="8" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-neutral-500 mb-2">Laissez vide pour ne pas modifier</p>
                <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-xs text-blue-800">
                        <span class="font-medium">Requis :</span> Minimum 8 caractères • Majuscules • Chiffres • Caractères spéciaux
                    </p>
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $producer->is_active) ? 'checked' : '' }} class="w-4 h-4 text-primary-600 border-neutral-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-neutral-700">Compte actif</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-neutral-200">
                <a href="{{ route('admin.producers.index') }}" class="px-6 py-2 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
@endsection




