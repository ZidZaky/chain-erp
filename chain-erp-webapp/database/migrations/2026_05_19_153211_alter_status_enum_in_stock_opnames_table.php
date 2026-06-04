<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE stock_opnames MODIFY COLUMN status ENUM('Draft', 'Counting', 'Need Approval', 'Completed', 'Rejected', 'Cancelled') NOT NULL DEFAULT 'Draft'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE stock_opnames MODIFY COLUMN status ENUM('Draft', 'Counting', 'Need Approval', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Draft'");
    }
};
