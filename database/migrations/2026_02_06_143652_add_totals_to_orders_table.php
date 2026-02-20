<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->integer('subtotal')->default(0);
            }
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->integer('shipping_cost')->default(0);
            }
            if (!Schema::hasColumn('orders', 'grand_total')) {
                $table->integer('grand_total')->default(0);
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'paid_at')) $table->dropColumn('paid_at');
            if (Schema::hasColumn('orders', 'grand_total')) $table->dropColumn('grand_total');
            if (Schema::hasColumn('orders', 'shipping_cost')) $table->dropColumn('shipping_cost');
            if (Schema::hasColumn('orders', 'subtotal')) $table->dropColumn('subtotal');
        });
    }
};
