<?php

namespace App\Helpers;

class PhoneHelper
{
    /**
     * Normaliser et formater un numéro de téléphone avec l'indicatif 221 si absent
     * Ajoute automatiquement le signe "+" devant l'indicatif
     *
     * @param string $phone
     * @return string
     */
    public static function normalize($phone)
    {
        if (empty($phone)) {
            return $phone;
        }

        // Supprimer tous les caractères non numériques sauf le +
        $phone = preg_replace('/[^\d+]/', '', $phone);

        // Si le numéro commence par +221, le remplacer par 221
        $phone = str_replace('+221', '221', $phone);

        // Si le numéro commence par 00221, le remplacer par 221
        $phone = preg_replace('/^00221/', '221', $phone);

        // Extraire uniquement les chiffres
        $digits = preg_replace('/\D/', '', $phone);

        // Si le numéro a 9 chiffres et commence par 7, 6, ou 5, ajouter 221
        if (strlen($digits) == 9 && in_array(substr($digits, 0, 1), ['7', '6', '5'])) {
            $digits = '221' . $digits;
        }

        // Si le numéro a déjà l'indicatif 221 (12 ou 13 chiffres), ajouter le "+"
        if ((strlen($digits) == 12 || strlen($digits) == 13) && str_starts_with($digits, '221')) {
            return '+' . $digits;
        }

        // Si le numéro n'a pas l'indicatif mais a 9 chiffres valides, ajouter 221 et le "+"
        if (strlen($digits) == 9 && in_array(substr($digits, 0, 1), ['7', '6', '5'])) {
            return '+221' . $digits;
        }

        // Si le numéro commence déjà par +, vérifier s'il a l'indicatif 221
        if (str_starts_with($phone, '+')) {
            $cleanPhone = str_replace('+', '', $phone);
            if (str_starts_with($cleanPhone, '221')) {
                return '+' . preg_replace('/\D/', '', $cleanPhone);
            }
        }

        // Retourner le numéro avec le "+" devant s'il a l'indicatif 221
        if (str_starts_with($digits, '221')) {
            return '+' . $digits;
        }

        // Retourner le numéro tel quel s'il n'a pas l'indicatif (cas rare)
        return $digits;
    }
}
