<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outbound_deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('outbound_number')->unique(); // Contoh: OUT-20260423-001
            $table->string('recipient_name');
            $table->text('shipping_address');
            $table->date('shipping_date');
            $table->string('driver_name')->nullable(); // Armada Internal
            $table->enum('status', ['Pending', 'Picking', 'Packing', 'Shipped', 'Cancelled'])->default('Pending');
            $table->foreignId('user_id')->constrained('users'); // Staff yang membuat order
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbound_deliveries');
    }
};
