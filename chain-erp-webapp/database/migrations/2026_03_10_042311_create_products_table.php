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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique(); // Kode barang
            $table->string('qr_token')->unique()->nullable(); // Tambahan untuk QR Global
            $table->string('name');
            $table->enum('type', ['Raw Material', 'Finished Good']);
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade');
            $table->text('description')->nullable();
            $table->decimal('stock_quantity', 15, 2)->default(0); // Untuk FR09
            $table->decimal('min_stock', 15, 2)->default(0);
            $table->decimal('purchase_price', 15, 2)->default(0); // Harga Beli (Untuk RM)
            $table->decimal('selling_price', 15, 2)->default(0); // Harga Jual (Untuk FG)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
