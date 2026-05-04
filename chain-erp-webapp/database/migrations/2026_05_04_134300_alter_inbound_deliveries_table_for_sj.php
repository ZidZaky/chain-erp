<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inbound_deliveries', function (Blueprint $table) {
            $table->foreignId('surat_jalan_id')->nullable()->after('id')->constrained('surat_jalans')->onDelete('set null');

            $table->dropForeign(['purchase_order_id']);
            $table->dropColumn('purchase_order_id');
        });

        DB::statement("ALTER TABLE inbound_deliveries MODIFY COLUMN reference_type ENUM('Surat Jalan', 'Work Order')");
    }

    public function down(): void
    {
        Schema::table('inbound_deliveries', function (Blueprint $table) {
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->onDelete('set null');
            $table->dropForeign(['surat_jalan_id']);
            $table->dropColumn('surat_jalan_id');
        });

        DB::statement("ALTER TABLE inbound_deliveries MODIFY COLUMN reference_type ENUM('Purchase Order', 'Work Order')");
    }
};
