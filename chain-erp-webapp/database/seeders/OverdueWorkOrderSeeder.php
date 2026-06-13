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
        // Menggunakan BOM spesifik untuk konsistensi data demo
        $bom = BomHeader::where('bom_code', 'BOM-SUPRA-01')->first();

        if (!$bom) {
            $this->command->error("BOM dengan kode 'BOM-SUPRA-01' tidak ditemukan. Pastikan BomSeeder sudah dijalankan.");
            return;
        }

        // Menggunakan user spesifik (misal: Manager) untuk konsistensi
        $user = User::where('role', 'Manager')->first();

        if (!$user) {
            $this->command->error("User dengan role 'Manager' tidak ditemukan. Pastikan UserSeeder sudah dijalankan.");
            return;
        }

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
            "notes" => "Seeder: Dummy data untuk testing fitur FR20 (Overdue Alert)"
        ]);

        $this->command->info("Work Order Overdue berhasil dibuat: {$workOrder->wo_number} dengan tenggat " . $workOrder->end_date);
    }
}
