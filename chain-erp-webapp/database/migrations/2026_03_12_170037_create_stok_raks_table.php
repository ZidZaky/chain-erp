<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_rak', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel rak
            $table->foreignId('rak_id')->constrained('rak')->onDelete('cascade');
            // Relasi ke tabel products zidan
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            $table->integer('qty')->default(0); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_rak');
    }
};
