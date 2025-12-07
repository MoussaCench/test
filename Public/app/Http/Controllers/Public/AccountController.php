<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Rules\UniquePhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;
use App\Notifications\VerifyEmailNotification;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher la page de compte
     */
    public function index()
    {
        $user = Auth::user();
        return view('public.account.index', compact('user'));
    }

    /**
     * Mettre à jour les informations du profil
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->password_confirmation, $user->password)) {
            return back()->withErrors(['password_confirmation' => 'Le mot de passe est incorrect.'])->withInput();
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => ['required', 'string', 'max:20', new UniquePhone($user->id)],
            'password_confirmation' => 'required',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'password_confirmation.required' => 'Le mot de passe est obligatoire pour confirmer les modifications.',
        ]);

        $emailChanged = $user->email !== $validated['email'];
        
        // Si l'utilisateur essaie de changer l'email mais que l'email actuel n'est pas vérifié
        if ($emailChanged && !$user->hasVerifiedEmail()) {
            return back()->withErrors(['email' => 'Vous devez d\'abord vérifier votre email actuel avant de pouvoir le modifier.'])->withInput();
        }

        // Vérifier que l'email n'est pas déjà utilisé par un autre utilisateur
        $emailExists = DB::table('users')
            ->where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($emailExists) {
            return back()->withErrors(['email' => 'Cet email est déjà utilisé par un autre compte.'])->withInput();
        }

        // Mettre à jour les informations
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        // Si l'email a changé, envoyer un email de vérification
        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->save();
            
            try {
                $user->sendEmailVerificationNotification();
                return redirect()->route('public.account.index')
                    ->with('success', 'Vos informations ont été mises à jour. Un email de vérification a été envoyé à votre nouvelle adresse email.');
            } catch (\Exception $e) {
                \Log::error('Erreur envoi email vérification: ' . $e->getMessage());
                return redirect()->route('public.account.index')
                    ->with('warning', 'Vos informations ont été mises à jour, mais l\'envoi de l\'email de vérification a échoué. Veuillez réessayer plus tard.');
            }
        }

        return redirect()->route('public.account.index')
            ->with('success', 'Vos informations ont été mises à jour avec succès.');
    }

    /**
     * Mettre à jour le mot de passe
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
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
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.required' => 'Le nouveau mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
            'password.symbols' => 'Le mot de passe doit contenir au moins un caractère spécial.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('public.account.index')
            ->with('success', 'Votre mot de passe a été modifié avec succès.');
    }
}

