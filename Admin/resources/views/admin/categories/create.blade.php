@extends('admin.layouts.app')

@section('title', 'Ajouter Catégorie - Admin Senrecolte')
@section('page-title', 'Ajouter une Catégorie')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-xl border border-neutral-100 overflow-hidden">
        <!-- En-tête -->
        <div class="bg-primary-600 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Nouvelle Catégorie</h2>
                    <p class="text-primary-100 text-sm">Créez une nouvelle catégorie de produits</p>
                </div>
            </div>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-8 space-y-6" autocomplete="off" onsubmit="return true;" id="category-create-form">
            @csrf

            <div class="space-y-2">
                <label for="name" class="flex items-center gap-2 text-sm font-semibold text-neutral-700">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Nom de la catégorie *
                </label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name') }}" 
                    required 
                    autocomplete="new-password"
                    data-lpignore="true"
                    data-form-type="other"
                    placeholder="Ex: Fruits et Légumes, Céréales, Produits laitiers..."
                    onkeydown="if(event.key === 'Enter') { event.preventDefault(); return false; }"
                    class="w-full px-4 py-3.5 border-2 border-neutral-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200 text-neutral-900 placeholder-neutral-400 bg-white"
                >
                @error('name')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="bg-neutral-50 rounded-xl p-4 border border-neutral-200">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <div class="relative">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', true) ? 'checked' : '' }} 
                            class="w-5 h-5 text-primary-600 border-neutral-300 rounded focus:ring-2 focus:ring-primary-500 cursor-pointer"
                        >
                    </div>
                    <div class="flex-1">
                        <span class="text-sm font-semibold text-neutral-700">Catégorie active</span>
                        <p class="text-xs text-neutral-500 mt-0.5">Les produits de cette catégorie seront visibles sur le site</p>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-neutral-200">
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 border-2 border-neutral-300 rounded-xl hover:bg-neutral-50 transition-all duration-200 font-semibold text-neutral-700">
                    Annuler
                </a>
                <button type="submit" class="px-8 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Créer la catégorie
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
