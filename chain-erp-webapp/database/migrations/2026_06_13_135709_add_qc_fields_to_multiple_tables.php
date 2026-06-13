<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('qc_image_primary')->nullable()->after('name');
            $table->string('qc_image_secondary')->nullable()->after('qc_image_primary');
            $table->json('qc_checklist')->nullable()->after('qc_image_secondary');
        });

        Schema::table('qc_inspections', function (Blueprint $table) {
            $table->json('defect_tallies')->nullable()->after('qty_reject');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['qc_image_primary', 'qc_image_secondary', 'qc_checklist']);
        });

        Schema::table('qc_inspections', function (Blueprint $table) {
            $table->dropColumn(['defect_tallies']);
        });
    }
};
