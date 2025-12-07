@extends('admin.layouts.app')

@section('title', 'Modifier Produit - Admin Senrecolte')
@section('page-title', 'Modifier Produit')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nom -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nom du produit *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required autocomplete="off" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catégorie -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-neutral-700 mb-2">Catégorie *</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prix -->
                <div>
                    <label for="price" class="block text-sm font-medium text-neutral-700 mb-2">Prix (FCFA) *</label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('price') border-red-500 @enderror">
                    @error('price')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-sm font-medium text-neutral-700 mb-2">Stock *</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('stock') border-red-500 @enderror">
                    @error('stock')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Unité -->
                <div>
                    <label for="unit" class="block text-sm font-medium text-neutral-700 mb-2">Unité *</label>
                    <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit) }}" required placeholder="kg, sac, pièce, litre..." class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('unit') border-red-500 @enderror">
                    @error('unit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Origine -->
                <div>
                    <label for="origine" class="block text-sm font-medium text-neutral-700 mb-2">Origine</label>
                    <input type="text" name="origine" id="origine" value="{{ old('origine', $product->origine) }}" placeholder="Ex: Dakar, Thiès..." class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('origine') border-red-500 @enderror">
                    @error('origine')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Statut -->
                <div>
                    <label for="status" class="block text-sm font-medium text-neutral-700 mb-2">Statut *</label>
                    <select name="status" id="status" required class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('status') border-red-500 @enderror">
                        <option value="pending" {{ old('status', $product->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="published" {{ old('status', $product->status) == 'published' ? 'selected' : '' }}>Publié</option>
                        <option value="rejected" {{ old('status', $product->status) == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-neutral-700 mb-2">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description courte -->
            <div>
                <label for="short_description" class="block text-sm font-medium text-neutral-700 mb-2">Description courte</label>
                <textarea name="short_description" id="short_description" rows="2" maxlength="500" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('short_description') border-red-500 @enderror">{{ old('short_description', $product->short_description) }}</textarea>
                <p class="mt-1 text-xs text-neutral-500">Maximum 500 caractères</p>
                @error('short_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description longue -->
            <div>
                <label for="long_description" class="block text-sm font-medium text-neutral-700 mb-2">Description longue</label>
                <textarea name="long_description" id="long_description" rows="6" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent @error('long_description') border-red-500 @enderror">{{ old('long_description', $product->long_description) }}</textarea>
                @error('long_description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actif -->
            <div>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="w-4 h-4 text-primary-600 border-neutral-300 rounded focus:ring-primary-500">
                    <span class="text-sm font-medium text-neutral-700">Produit actif</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-neutral-200">
                <a href="{{ route('admin.products.show', $product->id) }}" class="px-6 py-2 border border-neutral-300 rounded-lg hover:bg-neutral-50 transition-colors">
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


