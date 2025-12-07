<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function show(Request $request)
    {
        return view('public.contact', [
            'type' => $request->get('type', 'general')
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string|max:2000',
            'type' => 'nullable|in:general,producer',
            'location' => 'required_if:type,producer|nullable|string|max:255',
            'products' => 'required_if:type,producer|nullable|string|max:255',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'message.required' => 'Le message est obligatoire.',
            'location.required_if' => 'La localisation est obligatoire pour devenir producteur.',
            'products.required_if' => 'Les types de produits sont obligatoires pour devenir producteur.',
        ]);

        try {
            // Préparer les données pour l'email
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'message' => $validated['message'],
                'type' => $validated['type'] ?? 'general',
                'location' => $validated['location'] ?? null,
                'products' => $validated['products'] ?? null,
            ];

            // Envoyer l'email (vous pouvez configurer un mailer plus tard)
            // Pour l'instant, on log juste les données
            Log::info('Contact form submitted', $data);

            // TODO: Configurer l'envoi d'email réel
            // Mail::to('contact@senrecolte.com')->send(new ContactMail($data));

            $message = $validated['type'] == 'producer' 
                ? 'Votre demande de partenariat a été envoyée avec succès ! Nous vous contacterons bientôt.'
                : 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.';

            return redirect()->route('public.contact', ['type' => $validated['type'] ?? 'general'])
                ->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->withErrors(['error' => 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.']);
        }
    }
}




