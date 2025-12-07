<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\UniquePhone;
use App\Helpers\PhoneHelper;
use App\Services\AdminLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
        // Seul le super admin peut accéder
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isSuperAdmin()) {
                abort(403, 'Accès réservé au super administrateur.');
            }
            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = User::where('role', 'admin');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filtrage par type
        if ($request->filled('type')) {
            if ($request->type == 'super') {
                $query->where('is_super_admin', true);
            } elseif ($request->type == 'normal') {
                $query->where('is_super_admin', false);
            }
        }

        $admins = $query->latest()->paginate(15)->withQueryString();

        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => ['required', 'string', 'max:20', new UniquePhone()],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'is_super_admin' => 'boolean',
        ], [
            'name.required' => 'Le nom complet est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
        ]);

        // Normaliser le numéro de téléphone avec l'indicatif si absent
        $normalizedPhone = PhoneHelper::normalize($validated['phone']);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $normalizedPhone,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'is_super_admin' => $request->has('is_super_admin'),
            'is_active' => true,
        ]);

        // Logger l'action
        AdminLogService::log(
            'create',
            'admin',
            $admin->id,
            $admin->name,
            "Création de l'administrateur \"{$admin->name}\"" . ($admin->is_super_admin ? ' (Super Admin)' : ''),
            null,
            $request
        );

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur créé avec succès.');
    }

    public function edit($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);
        // Empêcher la modification d'un super admin par un autre super admin (sauf lui-même)
        if ($admin->isSuperAdmin() && $admin->id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas modifier un autre super administrateur.');
        }
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        // Empêcher la modification d'un super admin par un autre super admin (sauf lui-même)
        if ($admin->isSuperAdmin() && $admin->id !== auth()->id()) {
            abort(403, 'Vous ne pouvez pas modifier un autre super administrateur.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'phone' => ['required', 'string', 'max:20', new UniquePhone($admin->id)],
            'is_active' => 'boolean',
            'is_super_admin' => 'boolean',
            'password' => [
                'nullable',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
        ]);

        // Sauvegarder les anciennes valeurs
        $oldValues = $admin->only(['name', 'email', 'phone', 'is_active', 'is_super_admin']);

        // Normaliser le numéro de téléphone avec l'indicatif si absent
        $normalizedPhone = PhoneHelper::normalize($validated['phone']);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $normalizedPhone,
            'is_active' => $request->has('is_active'),
            'is_super_admin' => $request->has('is_super_admin'),
        ];

        // Calculer les changements
        $changes = [];
        foreach ($oldValues as $key => $oldValue) {
            $newValue = isset($data[$key]) ? $data[$key] : $admin->$key;
            if ($newValue != $oldValue) {
                $changes[$key] = ['old' => $oldValue, 'new' => $newValue];
            }
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
            $changes['password'] = ['old' => '***', 'new' => '***']; // Ne pas logger le mot de passe réel
        }

        $admin->update($data);

        // Logger l'action
        AdminLogService::log(
            'update',
            'admin',
            $admin->id,
            $admin->name,
            "Modification de l'administrateur \"{$admin->name}\"",
            $changes,
            $request
        );

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $admin = User::where('role', 'admin')->findOrFail($id);

        // Empêcher la suppression d'un super admin
        if ($admin->isSuperAdmin()) {
            return back()->with('error', 'Impossible de supprimer un super administrateur.');
        }

        // Empêcher la suppression de soi-même
        if ($admin->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        // Logger l'action avant la suppression
        AdminLogService::log(
            'delete',
            'admin',
            $admin->id,
            $admin->name,
            "Suppression de l'administrateur \"{$admin->name}\"",
            null,
            request()
        );

        $admin->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', 'Administrateur supprimé avec succès.');
    }
}




