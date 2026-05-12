<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rak;
use App\Models\Product;
use App\Models\StokRak;
use App\Http\Controllers\QrController;

class RakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $raks = [
            [
                'kode_rak' => 'RK-A01',
                'nama_rak' => 'Rak Bahan Baku Utama 1',
                'lokasi' => 'Zona A (Raw Material)',
                'kapasitas' => 5000, // Diperbesar kapasitasnya agar cukup menampung stok awal
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-A02',
                'nama_rak' => 'Rak Bahan Baku Sekunder',
                'lokasi' => 'Zona A (Raw Material)',
                'kapasitas' => 3000,
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-B01',
                'nama_rak' => 'Rak Barang Jadi 1',
                'lokasi' => 'Zona B (Finished Goods)',
                'kapasitas' => 10000,
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-C01',
                'nama_rak' => 'Rak Karantina QC',
                'lokasi' => 'Zona C (Karantina / QC)',
                'kapasitas' => 2000,
                'tipe_rak' => 'Karantina',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($raks as $rakData) {
            Rak::updateOrCreate(
                ['kode_rak' => $rakData['kode_rak']],
                $rakData
            );
        }

        // Seed StokRak after Raks are created to synchronize product stock properly
        $rakBahanBaku1 = Rak::where('kode_rak', 'RK-A01')->first();
        $rakBarangJadi1 = Rak::where('kode_rak', 'RK-B01')->first();

        // Ambil produk-produk yang sudah di-seed sebelumnya
        $rawMaterials = Product::where('type', 'Raw Material')->get();
        $finishedGoods = Product::where('type', 'Finished Good')->get();

        $qrController = app(QrController::class);

        // Tambahkan stok 500 ke tiap Raw Material di Rak Bahan Baku 1
        foreach ($rawMaterials as $rm) {
            StokRak::create([
                'rak_id' => $rakBahanBaku1->id,
                'product_id' => $rm->id,
                'qty' => 500
            ]);
            // Generate QR Token for the product
            $qrController->ensureProductHasToken($rm->id);
        }

        // Tambahkan stok 500 ke tiap Finished Good di Rak Barang Jadi 1
        foreach ($finishedGoods as $fg) {
            StokRak::create([
                'rak_id' => $rakBarangJadi1->id,
                'product_id' => $fg->id,
                'qty' => 500
            ]);
            // Generate QR Token for the product
            $qrController->ensureProductHasToken($fg->id);
        }
    }
}
