<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Champs pour stocker les modifications en attente
            $table->json('pending_data')->nullable()->after('status');
            $table->boolean('has_pending_changes')->default(false)->after('pending_data');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['pending_data', 'has_pending_changes']);
        });
    }
};
