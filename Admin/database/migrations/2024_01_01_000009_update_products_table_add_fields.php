<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->text('short_description')->nullable()->after('description');
            $table->text('long_description')->nullable()->after('short_description');
            $table->enum('status', ['pending', 'published', 'rejected'])->default('pending')->after('is_approved');
            $table->index(['category_id', 'status']);
            $table->index(['producer_id', 'status']);
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['short_description', 'long_description', 'status']);
            $table->dropIndex(['category_id', 'status']);
            $table->dropIndex(['producer_id', 'status']);
            $table->dropIndex(['slug']);
        });
    }
};








