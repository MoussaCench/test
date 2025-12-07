@extends('admin.layouts.app')

@section('title', 'Modifier Catégorie - Admin Senrecolte')
@section('page-title', 'Modifier Catégorie')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nom de la catégorie *</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required autocomplete="off" placeholder="Ex: Fruits et Légumes" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="w-4 h-4 text-primary-600 border-neutral-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-neutral-700">Catégorie active</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-neutral-200">
                <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-colors">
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




