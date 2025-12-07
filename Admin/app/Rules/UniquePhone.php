<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;

class UniquePhone implements Rule
{
    protected $excludeUserId;

    /**
     * Create a new rule instance.
     */
    public function __construct($excludeUserId = null)
    {
        $this->excludeUserId = $excludeUserId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if (empty($value)) {
            return false;
        }

        // Normaliser le numéro de téléphone (supprimer espaces, tirets, parenthèses)
        $normalized = $this->normalizePhone($value);

        // Vérifier si un numéro similaire existe (avec ou sans indicatif)
        $query = User::whereNotNull('phone')->where('phone', '!=', '');
        
        // Exclure l'utilisateur actuel si on est en mode update
        if ($this->excludeUserId) {
            $query->where('id', '!=', $this->excludeUserId);
        }
        
        $existingUsers = $query->get();
        
        foreach ($existingUsers as $user) {
            if (empty($user->phone)) {
                continue;
            }
            
            $existingNormalized = $this->normalizePhone($user->phone);
            
            // Comparer les numéros normalisés
            if ($this->arePhonesSimilar($normalized, $existingNormalized)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Normaliser un numéro de téléphone
     */
    private function normalizePhone($phone)
    {
        // Supprimer tous les caractères non numériques sauf le +
        $phone = preg_replace('/[^\d+]/', '', $phone);
        
        // Si le numéro commence par +221, le remplacer par 221
        $phone = str_replace('+221', '221', $phone);
        
        // Si le numéro commence par 00221, le remplacer par 221
        $phone = preg_replace('/^00221/', '221', $phone);
        
        // Si le numéro commence par 221, extraire le reste
        if (str_starts_with($phone, '221')) {
            $phone = '221' . preg_replace('/^221/', '', $phone);
        }
        
        // Extraire uniquement les chiffres
        $digits = preg_replace('/\D/', '', $phone);
        
        // Si le numéro a 9 chiffres et commence par 7, 6, ou 5, ajouter 221
        if (strlen($digits) == 9 && in_array(substr($digits, 0, 1), ['7', '6', '5'])) {
            $digits = '221' . $digits;
        }
        
        // Si le numéro a 12 chiffres et commence par 221, garder tel quel
        if (strlen($digits) == 12 && str_starts_with($digits, '221')) {
            return $digits;
        }
        
        // Si le numéro a 13 chiffres et commence par 221, garder tel quel
        if (strlen($digits) == 13 && str_starts_with($digits, '221')) {
            return $digits;
        }
        
        return $digits;
    }

    /**
     * Vérifier si deux numéros sont similaires (avec ou sans indicatif)
     */
    private function arePhonesSimilar($phone1, $phone2)
    {
        if (empty($phone1) || empty($phone2)) {
            return false;
        }

        // Si les numéros sont identiques
        if ($phone1 === $phone2) {
            return true;
        }

        // Extraire les 9 derniers chiffres de chaque numéro
        $last9_1 = substr($phone1, -9);
        $last9_2 = substr($phone2, -9);

        // Si les 9 derniers chiffres sont identiques, les numéros sont similaires
        if ($last9_1 === $last9_2 && strlen($last9_1) === 9) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Ce numéro de téléphone est déjà utilisé.';
    }
}

