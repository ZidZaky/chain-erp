<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkOrder;
use App\Models\BomHeader;
use App\Models\User;
use Carbon\Carbon;

class OverdueWorkOrderSeeder extends Seeder
{
    public function run(): void
    {
        $bom = BomHeader::first();
        
        if (!$bom) {
            $this->command->error("BOM belum ada, silakan jalankan seeder dasar (misal: BomSeeder) terlebih dahulu.");
            return;
        }

        $user = User::first(); 

        $workOrder = WorkOrder::create([
            "wo_number" => "SPK-OVD-" . date("Ymd") . "-" . rand(1000, 9999),
            "product_id" => $bom->product_id,
            "bom_id" => $bom->id,
            "qty_target" => 50,
            "qty_completed" => 10,
            "start_date" => Carbon::now()->subDays(10)->format("Y-m-d"),
            "end_date" => Carbon::now()->subDays(2)->format("Y-m-d"),
            "status" => "On Process",
            "user_started_id" => $user ? $user->id : null,
            "notes" => "Seeder dummy data untuk testing fitur FR20 (Overdue Alert)"
        ]);

        $this->command->info("Work Order Overdue berhasil dibuat: {$workOrder->wo_number} dengan tenggat " . $workOrder->end_date);
    }
}

