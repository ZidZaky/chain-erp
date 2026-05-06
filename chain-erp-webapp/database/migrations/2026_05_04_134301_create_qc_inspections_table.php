<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('qc_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inbound_delivery_id')->constrained('inbound_deliveries')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('user_id')->constrained('users');

            $table->integer('qty_pass')->default(0);
            $table->integer('qty_reject')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
};
