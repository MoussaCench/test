<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Supprimer l'ancienne contrainte si elle existe
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['producer_id']);
        });

        // Recréer la contrainte vers users
        Schema::table('products', function (Blueprint $table) {
            $table->foreign('producer_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['producer_id']);
        });

        // Remettre l'ancienne contrainte si nécessaire
        if (Schema::hasTable('producers')) {
            Schema::table('products', function (Blueprint $table) {
                $table->foreign('producer_id')->references('id')->on('producers')->onDelete('cascade');
            });
        }
    }
};








