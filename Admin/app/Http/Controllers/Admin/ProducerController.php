<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\UniquePhone;
use App\Helpers\PhoneHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProducerController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = User::where('role', 'producer')->with('producerProfile');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        $producers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.producers.index', compact('producers'));
    }

    public function show($id)
    {
        $producer = User::where('role', 'producer')
            ->with(['producerProfile', 'products' => function($q) {
                $q->with('category')->latest();
            }])
            ->findOrFail($id);

        $stats = [
            'total_products' => $producer->products()->count(),
            'published_products' => $producer->products()->where('status', 'published')->count(),
            'pending_products' => $producer->products()->where('status', 'pending')->count(),
            'total_orders' => \App\Models\Order::whereHas('orderItems.product', function($q) use ($producer) {
                $q->where('producer_id', $producer->id);
            })->count(),
        ];

        return view('admin.producers.show', compact('producer', 'stats'));
    }

    public function create()
    {
        return view('admin.producers.create');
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

        $producer = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $normalizedPhone,
            'password' => Hash::make($validated['password']),
            'role' => 'producer',
            'is_active' => true,
        ]);

        return redirect()->route('admin.producers.index')
            ->with('success', 'Producteur créé avec succès.');
    }

    public function edit($id)
    {
        $producer = User::where('role', 'producer')->findOrFail($id);
        return view('admin.producers.edit', compact('producer'));
    }

    public function update(Request $request, $id)
    {
        $producer = User::where('role', 'producer')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $producer->id,
            'phone' => ['required', 'string', 'max:20', new UniquePhone($producer->id)],
            'is_active' => 'boolean',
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
            'name.required' => 'Le nom complet est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
        ]);

        // Normaliser le numéro de téléphone avec l'indicatif si absent
        $normalizedPhone = PhoneHelper::normalize($validated['phone']);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $normalizedPhone,
            'is_active' => $request->has('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $producer->update($data);

        return redirect()->route('admin.producers.index')
            ->with('success', 'Producteur mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $producer = User::where('role', 'producer')->findOrFail($id);
        $producer->delete();

        return redirect()->route('admin.producers.index')
            ->with('success', 'Producteur supprimé avec succès.');
    }
}
