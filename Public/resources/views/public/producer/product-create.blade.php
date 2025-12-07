@extends('public.layouts.app')

@section('title', 'Ajouter un produit - Senrecolte')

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
                <h1 class="text-3xl font-display font-bold text-neutral-900 mb-8">Ajouter un produit</h1>

                <form method="POST" action="{{ route('public.producer.product.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="space-y-6">
                        <!-- Catégorie -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Catégorie *
                            </label>
                            <select 
                                id="category_id" 
                                name="category_id" 
                                required
                                class="input w-full @error('category_id') border-red-500 @enderror"
                            >
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach(\App\Models\Category::where('is_active', true)->get() as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Images -->
                        <div>
                            <label for="images" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Images du produit *
                            </label>
                            <input 
                                type="file" 
                                id="images" 
                                name="images[]" 
                                multiple 
                                accept="image/*" 
                                required
                                class="input w-full @error('images') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-sm text-neutral-500">Vous pouvez sélectionner plusieurs images (max 5, 3MB chacune). Formats acceptés: JPEG, PNG, JPG, WEBP</p>
                            @error('images')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @error('images.*')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Description du produit *
                            </label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="6" 
                                required
                                placeholder="Décrivez votre produit en détail..."
                                class="input w-full @error('description') border-red-500 @enderror"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prix et Unité -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="price" class="block text-sm font-semibold text-neutral-700 mb-2">
                                    Prix (FCFA) *
                                </label>
                                <input 
                                    type="number" 
                                    id="price" 
                                    name="price" 
                                    value="{{ old('price') }}" 
                                    min="0" 
                                    step="0.01" 
                                    required
                                    placeholder="Ex: 5000"
                                    class="input w-full @error('price') border-red-500 @enderror"
                                >
                                @error('price')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="unit" class="block text-sm font-semibold text-neutral-700 mb-2">
                                    Unité (kg/sac) *
                                </label>
                                <select 
                                    id="unit" 
                                    name="unit" 
                                    required
                                    class="input w-full @error('unit') border-red-500 @enderror"
                                >
                                    <option value="">Sélectionnez une unité</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                                    <option value="sac" {{ old('unit') == 'sac' ? 'selected' : '' }}>Sac</option>
                                    <option value="pièce" {{ old('unit') == 'pièce' ? 'selected' : '' }}>Pièce</option>
                                    <option value="litre" {{ old('unit') == 'litre' ? 'selected' : '' }}>Litre</option>
                                </select>
                                @error('unit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Origine -->
                        <div>
                            <label for="origine" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Origine du produit *
                            </label>
                            <input 
                                type="text" 
                                id="origine" 
                                name="origine" 
                                value="{{ old('origine') }}" 
                                required
                                placeholder="Ex: Dakar, Thiès, Kaolack..."
                                class="input w-full @error('origine') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-sm text-neutral-500">Indiquez la région ou la ville d'origine du produit</p>
                            @error('origine')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-neutral-700 mb-2">
                                Stock disponible *
                            </label>
                            <input 
                                type="number" 
                                id="stock" 
                                name="stock" 
                                value="{{ old('stock') }}" 
                                min="0" 
                                required
                                placeholder="Ex: 100"
                                class="input w-full @error('stock') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-sm text-neutral-500">Quantité disponible en stock</p>
                            @error('stock')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-sm text-yellow-800">
                            <strong>Note :</strong> Votre produit sera soumis pour validation par l'administrateur avant d'être publié.
                        </p>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <button type="submit" class="btn btn-primary flex-1">Créer le produit</button>
                        <a href="{{ route('public.producer.products') }}" class="btn btn-outline">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

