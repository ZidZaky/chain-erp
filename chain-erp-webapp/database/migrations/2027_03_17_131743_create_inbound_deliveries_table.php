<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inbound_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->onDelete('set null');
            $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->onDelete('set null');
            $table->string('reference_number'); // Nomor PO atau Production Order
            $table->enum('reference_type', ['Purchase Order', 'Production Order']); // Asal barang
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Relasi ke tabel barang
            $table->integer('expected_qty'); // Jumlah barang yang seharusnya datang
            $table->enum('status', ['Pending QC', 'Completed'])->default('Pending QC'); // Status proses
            $table->date('received_date'); // Tanggal terima barang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inbound_deliveries');
    }
};
