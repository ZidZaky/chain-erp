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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique(); // Misal: PO-20260402-001
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();

            // Status sesuai FR24: Draft, Submitted, Approved, Rejected, Selesai
            $table->enum('status', ['Draft', 'Submitted', 'Approved', 'Rejected', 'Selesai'])->default('Draft');
            $table->decimal('total_amount', 15, 2)->default(0);

            // Relasi ke User yang membuat dan menyetujui
            $table->foreignId('user_request_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('user_approved_id')->nullable()->constrained('users')->onDelete('restrict');

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
