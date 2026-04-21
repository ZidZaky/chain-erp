<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom pelacakan di tabel work_orders
        Schema::table('work_orders', function (Blueprint $table) {
            $table->decimal('qty_completed', 15, 2)->default(0)->after('qty_target');
            $table->foreignId('user_started_id')->nullable()->constrained('users')->onDelete('set null')->after('status');
            $table->foreignId('user_completed_id')->nullable()->constrained('users')->onDelete('set null')->after('user_started_id');
        });

        // 2. Buat tabel baru untuk Log Progress Harian
        Schema::create('work_order_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Siapa yang lapor
            $table->decimal('qty_reported', 15, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_progress');
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropForeign(['user_started_id']);
            $table->dropForeign(['user_completed_id']);
            $table->dropColumn(['qty_completed', 'user_started_id', 'user_completed_id']);
        });
    }
};
