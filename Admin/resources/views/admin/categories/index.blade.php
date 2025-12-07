@extends('admin.layouts.app')

@section('title', 'Catégories - Admin Senrecolte')
@section('page-title', 'Gestion des Catégories')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-neutral-900">Catégories</h2>
            <p class="text-neutral-600 mt-1">Gérez les catégories de produits</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Ajouter une catégorie
        </a>
    </div>

    <!-- Barre de recherche -->
    <div class="bg-white rounded-xl shadow-md p-6 border border-neutral-200">
        <form method="GET" action="{{ route('admin.categories.index') }}" id="search-form" class="flex gap-4">
            <div class="flex-1 relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher une catégorie..." autocomplete="off" class="w-full pl-10 pr-4 py-2.5 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-200">
                <svg class="w-5 h-5 text-neutral-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <button type="submit" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 transition-all duration-200 font-medium shadow-sm hover:shadow-md">
                Rechercher
            </button>
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-all duration-200 font-medium">
                Réinitialiser
            </a>
        </form>
    </div>

    <!-- Liste des catégories -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-neutral-200" id="results-container">
        @if($categories->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                @foreach($categories as $category)
                    <div class="border border-neutral-200 rounded-xl p-6 hover:shadow-lg transition-all">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-neutral-900 mb-2">{{ $category->name }}</h3>
                                @if($category->description)
                                    <p class="text-sm text-neutral-600 line-clamp-2">{{ $category->description }}</p>
                                @endif
                            </div>
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $category->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-sm text-neutral-500 mb-4">
                            <span>Créée le {{ $category->created_at->format('d/m/Y') }}</span>
                            <span>{{ $category->products()->count() }} produit(s)</span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="flex-1 text-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                Modifier
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t border-neutral-200" id="pagination-container">
                {{ $categories->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="w-24 h-24 mx-auto text-neutral-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-neutral-900 mb-2">Aucune catégorie</h3>
                <p class="text-neutral-600 mb-6">Aucune catégorie ne correspond à vos critères de recherche.</p>
                <a href="{{ route('admin.categories.create') }}" class="inline-block bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors">
                    Créer la première catégorie
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
