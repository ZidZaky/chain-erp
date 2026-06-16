<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();

            // TAMBAHAN: Status 'Need Revision'
            $table->enum('status', ['Draft', 'Submitted', 'Need Revision', 'Approved', 'Rejected', 'Selesai', 'On Delivery', 'Selesai Semua', 'Selesai Parsial'])->default('Draft');

            // TAMBAHAN: Status Keuangan
            $table->enum('payment_status', ['Hutang', 'Lunas', 'Beli'])->default('Hutang');

            $table->decimal('total_amount', 15, 2)->default(0);

            $table->foreignId('user_request_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('user_approved_id')->nullable()->constrained('users')->onDelete('restrict');

            $table->text('notes')->nullable();

            $table->text('revision_note')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
