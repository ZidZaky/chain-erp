<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSupplierSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID Produk
        $karet = Product::where('sku', 'RM-001')->firstOrFail()->id;
        $baja = Product::where('sku', 'RM-002')->firstOrFail()->id;
        $asbes = Product::where('sku', 'RM-003')->firstOrFail()->id;
        $lem = Product::where('sku', 'RM-004')->firstOrFail()->id;
        $kardus = Product::where('sku', 'RM-005')->firstOrFail()->id;

        // Ambil ID Supplier
        $supKaretNusantara = Supplier::where('code', 'SUP-001')->firstOrFail()->id;
        $supBajaIndo = Supplier::where('code', 'SUP-002')->firstOrFail()->id;
        $supKimiaMaju = Supplier::where('code', 'SUP-003')->firstOrFail()->id;
        $supKemasanJaya = Supplier::where('code', 'SUP-004')->firstOrFail()->id;

        // MAPPING RELASI (Skenario Cerdas)

        // 1. PT Karet Nusantara hanya jual Karet
        Product::find($karet)->suppliers()->attach([$supKaretNusantara]);

        // 2. CV Baja Indo jual Baja DAN Karet (Ini untuk ngetes sistem lebih milih ini pas bikin Supra)
        Product::find($baja)->suppliers()->attach([$supBajaIndo]);
        Product::find($karet)->suppliers()->attach([$supBajaIndo]);

        // 3. UD Kimia Maju jual Asbes DAN Lem (Biar di-grouping pas bikin Vario)
        Product::find($asbes)->suppliers()->attach([$supKimiaMaju]);
        Product::find($lem)->suppliers()->attach([$supKimiaMaju]);

        // 4. PT Kemasan Jaya khusus jual Kardus
        Product::find($kardus)->suppliers()->attach([$supKemasanJaya]);
    }
}
