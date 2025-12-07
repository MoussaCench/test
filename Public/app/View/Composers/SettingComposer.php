<?php

namespace App\View\Composers;

use App\Models\Setting;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class SettingComposer
{
    /**
     * Normaliser le chemin d'une image pour qu'il soit accessible
     */
    private function normalizeImagePath($path)
    {
        if (!$path) {
            return null;
        }

        // Si c'est déjà une URL complète, la retourner
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        // Nettoyer le chemin
        $relativePath = str_replace(['/storage/', 'storage/'], '', $path);
        
        // Vérifier d'abord dans le storage public du projet actuel (Public)
        if (Storage::disk('public')->exists($relativePath)) {
            return asset('storage/' . $relativePath);
        }
        
        // Essayer aussi dans Admin storage (fallback)
        $adminStoragePath = base_path('../Admin/storage/app/public/' . $relativePath);
        if (file_exists($adminStoragePath)) {
            // Copier l'image dans Public storage si elle n'existe pas
            $publicStoragePath = storage_path('app/public/' . $relativePath);
            $publicStorageDir = dirname($publicStoragePath);
            if (!is_dir($publicStorageDir)) {
                mkdir($publicStorageDir, 0755, true);
            }
            if (!file_exists($publicStoragePath)) {
                copy($adminStoragePath, $publicStoragePath);
            }
            return asset('storage/' . $relativePath);
        }

        // Si le chemin commence par storage/ sans le slash initial
        if (str_starts_with($path, 'storage/')) {
            $cleanPath = str_replace('storage/', '', $path);
            if (Storage::disk('public')->exists($cleanPath)) {
                return asset('storage/' . $cleanPath);
            }
        }

        // Sinon, utiliser asset() directement
        return asset($path);
    }

    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $logo = Setting::get('logo', null);
        $heroBackground = Setting::get('hero_background', null);

        $view->with('logo', $this->normalizeImagePath($logo));
        $view->with('heroBackground', $this->normalizeImagePath($heroBackground));
        $view->with('siteName', Setting::get('site_name', 'Senrecolte'));
        $view->with('siteDescription', Setting::get('site_description', 'Produits Agricoles Locaux'));
        $view->with('contactEmail', Setting::get('contact_email', 'contact@senrecolte.com'));
        $view->with('contactPhone', Setting::get('contact_phone', '+221 [numéro]'));
    }
}

