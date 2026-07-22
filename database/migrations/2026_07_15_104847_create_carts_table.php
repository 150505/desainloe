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
    Schema::create('carts', function (Blueprint $table) {

        $table->id();

        // User yang memiliki cart
        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        // Produk yang dimasukkan ke cart
        $table->foreignId('product_id')
              ->constrained()
              ->cascadeOnDelete();

        // Jumlah produk
        $table->unsignedInteger('quantity')->default(1);

        $table->timestamps();

        // Satu user hanya boleh punya satu product yang sama di cart
        $table->unique([
            'user_id',
            'product_id'
        ]);

    });
}
};
