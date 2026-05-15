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
        Schema::create('master_production_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('mps_code')->unique(); // Contoh: MPS-20260402-01
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');

            // Menyimpan ID resep yang AKTIF saat MPS ini dibuat
            $table->foreignId('bom_header_id')->constrained('bom_headers')->onDelete('restrict');

            $table->decimal('qty_plan', 15, 2); // Target produksi FG
            $table->date('target_date'); // Kapan mau diproduksi?
            $table->enum('status', ['Draft', 'Calculated', 'Scheduled', 'In Progress', 'Completed', 'Canceled'])->default('Draft');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_production_schedules');
    }
};
