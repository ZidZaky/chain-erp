<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qc_inspections', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel inbound_deliveries
            $table->foreignId('inbound_delivery_id')->constrained('inbound_deliveries')->onDelete('cascade');

            $table->integer('qty_pass')->default(0); // Jumlah lolos QC
            $table->integer('qty_reject')->default(0); // Jumlah cacat/reject
            $table->text('notes')->nullable(); // Catatan kerusakan (opsional jika pass semua)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qc_inspections');
    }
};
