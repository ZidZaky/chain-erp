<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outbound_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outbound_delivery_id')->constrained('outbound_deliveries')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->integer('qty_requested'); // Jumlah yang diminta di awal
            $table->integer('qty_picked')->default(0); // Jumlah aktual yang diambil dari rak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbound_details');
    }
};
