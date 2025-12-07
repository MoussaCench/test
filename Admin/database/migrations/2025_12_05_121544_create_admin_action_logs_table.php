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
        Schema::create('admin_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->string('admin_name');
            $table->string('action_type'); // create, update, delete, approve, reject, etc.
            $table->string('resource_type'); // product, customer, order, category, etc.
            $table->unsignedBigInteger('resource_id')->nullable();
            $table->string('resource_name')->nullable(); // Nom du produit, client, etc.
            $table->text('description')->nullable(); // Description détaillée de l'action
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('location')->nullable(); // Ville, Pays
            $table->json('changes')->nullable(); // Changements effectués (pour update)
            $table->timestamps();
            
            $table->index(['admin_id', 'created_at']);
            $table->index(['resource_type', 'resource_id']);
            $table->index('action_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_action_logs');
    }
};
