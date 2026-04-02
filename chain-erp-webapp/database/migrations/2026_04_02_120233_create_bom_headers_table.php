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
        Schema::create('bom_headers', function (Blueprint $table) {
            $table->id();
            $table->string('bom_code')->unique(); // Contoh: BOM-FG001
            // Relasi ke tabel products (Khusus type: Finished Good)
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->text('notes')->nullable(); // Catatan resep
            $table->boolean('is_active')->default(true); // Status aktif/tidak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_headers');
    }
};
