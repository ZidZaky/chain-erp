<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE stock_opnames MODIFY COLUMN status ENUM('Need Approval', 'Completed', 'Rejected') NOT NULL DEFAULT 'Need Approval'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE stock_opnames MODIFY COLUMN status ENUM('Need Approval', 'Completed') NOT NULL DEFAULT 'Need Approval'");
    }
};
