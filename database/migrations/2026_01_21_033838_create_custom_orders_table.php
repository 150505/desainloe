<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();

            $table->string('product', 50);
            $table->string('size', 10)->nullable();
            $table->string('color', 30);
            $table->unsignedInteger('qty');
            $table->string('note', 500)->nullable();

            // path file di storage/public
            $table->string('file', 255);

            // status admin
            $table->string('status', 30)->default('pending'); // pending|processing|done|cancelled

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
