<?php

namespace Database\Seeders;

use App\Models\MasterProductionSchedule;
use App\Models\Product;
use App\Models\BomHeader;
use Illuminate\Database\Seeder;

class MpsSeeder extends Seeder
{
    public function run(): void
    {
        $fgVario = Product::where('sku', 'FG-001')->firstOrFail()->id;
        $bomVario = BomHeader::where('bom_code', 'BOM-VARIO-01')->firstOrFail()->id;

        $fgSupra = Product::where('sku', 'FG-002')->firstOrFail()->id;
        $bomSupra = BomHeader::where('bom_code', 'BOM-SUPRA-01')->firstOrFail()->id;

        $fgVarioFull = Product::where('sku', 'FG-004')->firstOrFail()->id;
        $bomVarioFull = BomHeader::where('bom_code', 'BOM-FULL-VARIO-01')->firstOrFail()->id;

        // SKENARIO 1 (Historical/Reserved): Bikin Gasket Cylinder Head Vario
        // Status Calculated = Stok Material untuk BOM-VARIO-01 sudah di-booking (Reserved)
        MasterProductionSchedule::create([
            'mps_code' => 'MPS-VARIO-HEAD-HIST',
            'product_id' => $fgVario,
            'bom_header_id' => $bomVario,
            'target_date' => '2026-05-05',
            'qty_plan' => 200,
            'status' => 'Calculated', 
        ]);

        // SKENARIO 2 (Historical/Reserved): Bikin Supra
        // Status Calculated = Stok Material untuk BOM-SUPRA-01 sudah di-booking (Reserved)
        MasterProductionSchedule::create([
            'mps_code' => 'MPS-SUPRA-HIST',
            'product_id' => $fgSupra,
            'bom_header_id' => $bomSupra, 
            'target_date' => '2026-05-08',
            'qty_plan' => 500,
            'status' => 'Calculated',
        ]);

        // SKENARIO 3 (Future): Bikin Paket Gasket Vario Full Set (MULTI TIER BOM)
        // Status Draft = Belum kalkulasi. Ketika tombol MRP ditekan, sistem harus:
        // 1. Membongkar FG-004 -> Butuh FG-001 & FG-003 -> Membongkar lagi sampai Raw Material
        // 2. Memeriksa ketersediaan Raw Material
        // 3. Mengurangi stok Raw Material dengan Reserved Stock dari Skenario 1 dan 2 (PAB)
        MasterProductionSchedule::create([
            'mps_code' => 'MPS-VARIO-FULLSET-FUTURE',
            'product_id' => $fgVarioFull,
            'bom_header_id' => $bomVarioFull, 
            'target_date' => '2026-05-15',
            'qty_plan' => 1000,
            'status' => 'Draft',
        ]);
    }
}
