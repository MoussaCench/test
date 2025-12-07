<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'user_id')) {
                $table->renameColumn('user_id', 'client_id');
            }
            if (!Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 10, 2)->after('total');
            }
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->enum('payment_method', ['cod', 'mobile_money'])->default('cod')->after('status');
            }
            if (!Schema::hasColumn('orders', 'shipping_address')) {
                $table->json('shipping_address')->nullable()->after('customer_address');
            }
        });
        
        // Modifier le type de status si nécessaire
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('new', 'confirmed', 'preparing', 'delivered', 'cancelled', 'pending', 'processing', 'completed') DEFAULT 'new'");
        
        Schema::table('orders', function (Blueprint $table) {
            $table->index(['client_id', 'status']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('client_id', 'user_id');
            $table->dropColumn(['total_amount', 'payment_method', 'shipping_address']);
            $table->dropIndex(['client_id', 'status']);
            $table->dropIndex(['status']);
        });
    }
};

