@extends('public.layouts.app')

@section('title', 'Modifier le produit - Senrecolte')

@section('content')
<div class="bg-neutral-50 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('public.producer.products') }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Retour à mes produits
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-soft p-8">
                <h1 class="text-3xl font-display font-bold text-neutral-900 mb-8">Modifier le produit</h1>

                <form method="POST" action="{{ route('public.producer.product.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-neutral-700 mb-2">Nom du produit *</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required class="input w-full @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-neutral-700 mb-2">Catégorie *</label>
                            <select id="category_id" name="category_id" required class="input w-full @error('category_id') border-red-500 @enderror">
                                <option value="">Sélectionnez une catégorie</option>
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

                        <div>
                            <label for="unit" class="block text-sm font-medium text-neutral-700 mb-2">Unité *</label>
                            <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="Ex: kg, sac, pièce" required class="input w-full @error('unit') border-red-500 @enderror">
                            @error('unit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-neutral-700 mb-2">Prix (FCFA) *</label>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required class="input w-full @error('price') border-red-500 @enderror">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock" class="block text-sm font-medium text-neutral-700 mb-2">Stock disponible *</label>
                            <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required class="input w-full @error('stock') border-red-500 @enderror">
                            @error('stock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="short_description" class="block text-sm font-medium text-neutral-700 mb-2">Description courte</label>
                            <textarea id="short_description" name="short_description" rows="2" class="input w-full @error('short_description') border-red-500 @enderror">{{ old('short_description', $product->short_description) }}</textarea>
                            @error('short_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="long_description" class="block text-sm font-medium text-neutral-700 mb-2">Description détaillée</label>
                            <textarea id="long_description" name="long_description" rows="5" class="input w-full @error('long_description') border-red-500 @enderror">{{ old('long_description', $product->long_description) }}</textarea>
                            @error('long_description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-neutral-700 mb-2">Images actuelles</label>
                            @if($product->images && count($product->images) > 0)
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                                    @foreach($product->images as $image)
                                        <div class="relative">
                                            <img src="{{ $image }}" alt="Image produit" class="w-full h-32 object-cover rounded-lg">
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-neutral-500 mb-4">Aucune image</p>
                            @endif
                            <label for="images" class="block text-sm font-medium text-neutral-700 mb-2">Ajouter de nouvelles images (max 5, 3MB chacune)</label>
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="input w-full @error('images') border-red-500 @enderror">
                            <p class="mt-1 text-sm text-neutral-500">Les nouvelles images seront ajoutées aux images existantes</p>
                            @error('images')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @error('images.*')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <strong>Note :</strong> Les modifications seront soumises pour validation par l'administrateur.
                        </p>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="btn btn-primary flex-1">Enregistrer les modifications</button>
                        <a href="{{ route('public.producer.products') }}" class="btn btn-outline">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection







