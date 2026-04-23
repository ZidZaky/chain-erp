<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->unique(); // Contoh: SO-20260424-001
            $table->date('opname_date');
            $table->enum('status', ['Draft', 'Counting', 'Need Approval', 'Completed', 'Cancelled'])->default('Draft');
            $table->foreignId('created_by')->constrained('users'); // Staff/Kepala Gudang yang membuat
            $table->foreignId('approved_by')->nullable()->constrained('users'); // Manager yang menyetujui
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
