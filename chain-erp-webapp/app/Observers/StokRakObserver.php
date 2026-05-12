<?php

namespace App\Observers;

use App\Models\StokRak;
use App\Models\Product;

class StokRakObserver
{
    /**
     * Dijalankan setiap kali data StokRak ditambah atau diupdate.
     */
    public function saved(StokRak $stokRak): void
    {
        $this->updateGlobalStock($stokRak->product_id);
    }

    /**
     * Dijalankan setiap kali data StokRak dihapus.
     */
    public function deleted(StokRak $stokRak): void
    {
        $this->updateGlobalStock($stokRak->product_id);
    }

    /**
     * Fungsi untuk menghitung ulang dan update stok di tabel Products
     */
    private function updateGlobalStock($productId)
    {
        // Hitung total kuantitas dari semua rak untuk produk ini
        // GANTI 'qty' DENGAN NAMA KOLOM JUMLAH DI TABEL stok_raks KAMU (misal: 'quantity' atau 'stok')
        $totalStok = StokRak::where('product_id', $productId)->sum('qty');

        // Update stok global di tabel produk
        Product::where('id', $productId)->update([
            'stock_quantity' => $totalStok
        ]);
    }
}
