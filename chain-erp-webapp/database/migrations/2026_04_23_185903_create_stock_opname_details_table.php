<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();

            // Relasi ke Header SO
            $table->foreignId('stock_opname_id')->constrained('stock_opnames')->onDelete('cascade');

            // PERBAIKAN: Arahkan secara eksplisit ke tabel 'rak'
            $table->foreignId('rak_id')->constrained('rak')->onDelete('restrict');

            // Relasi ke Produk
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');

            $table->integer('system_qty');
            $table->integer('physical_qty')->nullable();
            $table->integer('variance')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_details');
    }
};
