@extends('admin.layouts.app')

@section('title', 'Paramètres - Admin Senrecolte')
@section('page-title', 'Paramètres')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-md p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="hero_background" class="block text-sm font-medium text-neutral-700 mb-2">Image Hero Background</label>
                @if(isset($allSettings['hero_background']) && $allSettings['hero_background']->value)
                    <div class="mb-4">
                        <img src="{{ $allSettings['hero_background']->value }}" alt="Hero Background" class="w-full h-48 object-cover rounded-lg">
                    </div>
                @endif
                <input type="file" name="hero_background" id="hero_background" accept="image/*" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="mt-1 text-xs text-neutral-500">Format: JPEG, PNG, JPG, WEBP (max 5MB)</p>
            </div>

            <div>
                <label for="logo" class="block text-sm font-medium text-neutral-700 mb-2">Logo</label>
                @if(isset($allSettings['logo']) && $allSettings['logo']->value)
                    <div class="mb-4">
                        <img src="{{ $allSettings['logo']->value }}" alt="Logo" class="h-20 object-contain rounded-lg">
                    </div>
                @endif
                <input type="file" name="logo" id="logo" accept="image/*" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <p class="mt-1 text-xs text-neutral-500">Format: JPEG, PNG, JPG, WEBP, SVG (max 2MB)</p>
            </div>

            <div>
                <label for="site_name" class="block text-sm font-medium text-neutral-700 mb-2">Nom du site</label>
                <input type="text" name="site_name" id="site_name" value="{{ old('site_name', isset($allSettings['site_name']) ? $allSettings['site_name']->value : '') }}" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>

            <div>
                <label for="site_description" class="block text-sm font-medium text-neutral-700 mb-2">Description du site</label>
                <textarea name="site_description" id="site_description" rows="3" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('site_description', isset($allSettings['site_description']) ? $allSettings['site_description']->value : '') }}</textarea>
            </div>

            <div class="border-t border-neutral-200 pt-6">
                <h3 class="text-lg font-semibold text-neutral-900 mb-4">Informations de contact</h3>
                
                <div class="space-y-4">
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-neutral-700 mb-2">Email de contact</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', isset($allSettings['contact_email']) ? $allSettings['contact_email']->value : '') }}" placeholder="contact@senrecolte.com" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-sm font-medium text-neutral-700 mb-2">Numéro de téléphone</label>
                        <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', isset($allSettings['contact_phone']) ? $allSettings['contact_phone']->value : '') }}" placeholder="+221 XX XXX XX XX" class="w-full px-4 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-neutral-200">
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg hover:bg-primary-700 transition-colors">
                    Enregistrer les paramètres
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

