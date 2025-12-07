<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $allSettings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('allSettings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_background' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        // Gestion de l'image hero background
        if ($request->hasFile('hero_background')) {
            // Supprimer l'ancienne image si elle existe
            $oldHero = Setting::get('hero_background');
            if ($oldHero) {
                $oldPath = str_replace(['/storage/', 'storage/'], '', $oldHero);
                // Supprimer dans Admin storage
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                // Supprimer dans Public storage
                $publicStoragePath = base_path('../Public/storage/app/public/' . $oldPath);
                if (file_exists($publicStoragePath)) {
                    unlink($publicStoragePath);
                }
            }
            
            // Stocker dans Admin storage
            $path = $request->file('hero_background')->store('settings', 'public');
            
            // Copier aussi dans Public storage pour qu'il soit accessible depuis Public
            $publicStorageDir = base_path('../Public/storage/app/public/settings');
            if (!is_dir($publicStorageDir)) {
                mkdir($publicStorageDir, 0755, true);
            }
            $publicStoragePath = $publicStorageDir . '/' . basename($path);
            copy(
                storage_path('app/public/' . $path),
                $publicStoragePath
            );
            
            // Stocker le chemin relatif
            Setting::set('hero_background', 'storage/' . $path, 'image', 'Image de fond hero');
        }

        // Gestion du logo
        if ($request->hasFile('logo')) {
            // Supprimer l'ancienne image si elle existe
            $oldLogo = Setting::get('logo');
            if ($oldLogo) {
                $oldPath = str_replace(['/storage/', 'storage/'], '', $oldLogo);
                // Supprimer dans Admin storage
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                // Supprimer dans Public storage
                $publicStoragePath = base_path('../Public/storage/app/public/' . $oldPath);
                if (file_exists($publicStoragePath)) {
                    unlink($publicStoragePath);
                }
            }
            
            // Stocker dans Admin storage
            $path = $request->file('logo')->store('settings', 'public');
            
            // Copier aussi dans Public storage pour qu'il soit accessible depuis Public
            $publicStorageDir = base_path('../Public/storage/app/public/settings');
            if (!is_dir($publicStorageDir)) {
                mkdir($publicStorageDir, 0755, true);
            }
            $publicStoragePath = $publicStorageDir . '/' . basename($path);
            copy(
                storage_path('app/public/' . $path),
                $publicStoragePath
            );
            
            // Stocker le chemin relatif
            Setting::set('logo', 'storage/' . $path, 'image', 'Logo du site');
        }

        // Autres paramètres texte
        if ($request->filled('site_name')) {
            Setting::set('site_name', $request->site_name, 'text', 'Nom du site');
        }

        if ($request->filled('site_description')) {
            Setting::set('site_description', $request->site_description, 'text', 'Description du site');
        }

        if ($request->filled('contact_email')) {
            Setting::set('contact_email', $request->contact_email, 'text', 'Email de contact');
        }

        if ($request->filled('contact_phone')) {
            Setting::set('contact_phone', $request->contact_phone, 'text', 'Numéro de téléphone de contact');
        }

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}

