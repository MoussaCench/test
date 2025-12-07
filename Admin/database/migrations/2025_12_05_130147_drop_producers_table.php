<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Supprime la table producers qui n'est plus utilisée.
     * Les producteurs sont maintenant dans la table users avec role='producer'.
     * Les produits utilisent producer_id qui fait référence à users.id, pas à producers.id.
     */
    public function up(): void
    {
        // Supprimer la table producers si elle existe (non utilisée)
        if (Schema::hasTable('producers')) {
            Schema::dropIfExists('producers');
        }
    }

    /**
     * Reverse the migrations.
     * 
     * Note: Cette migration ne peut pas être inversée car la table a été supprimée intentionnellement.
     * Si nécessaire, recréer la table avec la migration originale :
     * - 2024_01_01_000002_create_producers_table.php
     */
    public function down(): void
    {
        // Ne rien faire - la table a été supprimée intentionnellement
        // Pour restaurer, utiliser la migration originale :
        // - 2024_01_01_000002_create_producers_table.php
    }
};
