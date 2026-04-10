<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rak;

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
                'kapasitas' => 50,
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-A02',
                'nama_rak' => 'Rak Bahan Baku Sekunder',
                'lokasi' => 'Zona A (Raw Material)',
                'kapasitas' => 30,
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-B01',
                'nama_rak' => 'Rak Barang Jadi 1',
                'lokasi' => 'Zona B (Finished Goods)',
                'kapasitas' => 100,
                'tipe_rak' => 'Reguler',
                'status' => 'Tersedia',
            ],
            [
                'kode_rak' => 'RK-C01',
                'nama_rak' => 'Rak Karantina QC',
                'lokasi' => 'Zona C (Karantina / QC)',
                'kapasitas' => 200, 
                'tipe_rak' => 'Karantina',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($raks as $rak) {
            Rak::updateOrCreate(
                ['kode_rak' => $rak['kode_rak']], 
                $rak
            );
        }
    }
}