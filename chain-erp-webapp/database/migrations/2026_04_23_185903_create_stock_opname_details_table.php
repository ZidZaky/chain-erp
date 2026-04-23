<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained('stock_opnames')->onDelete('cascade');
            $table->foreignId('rak_id')->constrained('raks'); // Lokasi rak spesifik
            $table->foreignId('product_id')->constrained('products'); // Barang yang dihitung
            $table->integer('system_qty'); // Jumlah di database saat SO dibuat (disembunyikan dari staf)
            $table->integer('physical_qty')->nullable(); // Jumlah yang ditemukan fisik di rak
            $table->integer('variance')->nullable(); // Selisih (physical_qty - system_qty)
            $table->text('notes')->nullable(); // Keterangan jika ada selisih (misal: "rusak")
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
    }
};
