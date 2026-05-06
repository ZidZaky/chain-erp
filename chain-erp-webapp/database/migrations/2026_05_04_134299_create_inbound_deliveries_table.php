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
            $table->string('reference_number');
            // UBAH: Gunakan 'Work Order' agar sinkron dengan istilah di View/Controller Anda
            $table->enum('reference_type', ['Purchase Order', 'Work Order']);

            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('cascade');
            $table->integer('expected_qty')->nullable();

            $table->enum('status', ['Pending QC', 'Completed'])->default('Pending QC');
            $table->date('received_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inbound_deliveries');
    }
};
