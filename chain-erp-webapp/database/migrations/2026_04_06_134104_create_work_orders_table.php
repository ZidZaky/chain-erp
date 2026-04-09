<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('wo_number')->unique(); // Misal: SPK-20260406-01

            // Relasi opsional ke MPS (Karena SPK bisa dari MPS atau dibuat manual)
            $table->foreignId('mps_id')->nullable()->constrained('master_production_schedules')->onDelete('set null');

            // Relasi ke Produk Jadi (FG) dan Resep (BOM) yang digunakan
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('bom_id')->constrained('bom_headers')->onDelete('restrict');

            $table->decimal('qty_target', 15, 2); // Jumlah FG yang mau diproduksi

            // FR18: Penjadwalan Produksi
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // FR20: Monitoring Status
            $table->enum('status', ['Draft', 'Scheduled', 'On Process', 'Completed', 'Canceled'])->default('Draft');

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
