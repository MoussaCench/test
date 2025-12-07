<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Supprime les tables inutilisées :
     * - admin_actions : remplacée par admin_action_logs
     * - carts : non utilisée (panier géré via session dans Public)
     */
    public function up(): void
    {
        // Supprimer la table admin_actions si elle existe (remplacée par admin_action_logs)
        if (Schema::hasTable('admin_actions')) {
            Schema::dropIfExists('admin_actions');
        }

        // Supprimer la table carts si elle existe (non utilisée dans Admin)
        if (Schema::hasTable('carts')) {
            Schema::dropIfExists('carts');
        }
    }

    /**
     * Reverse the migrations.
     * 
     * Note: Cette migration ne peut pas être inversée car les tables ont été supprimées.
     * Si nécessaire, recréer les tables avec leurs migrations originales.
     */
    public function down(): void
    {
        // Ne rien faire - les tables ont été supprimées intentionnellement
        // Pour restaurer, utiliser les migrations originales :
        // - 2024_01_01_000011_create_admin_actions_table.php
        // - 2024_01_01_000012_create_carts_table.php
    }
};
