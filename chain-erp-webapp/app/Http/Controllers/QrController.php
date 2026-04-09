<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class QrController extends Controller
{
    /**
     * FUNGSI HELPER: Memastikan produk memiliki token QR.
     * Dibuat public agar bisa dipanggil oleh InboundController saat QC selesai.
     */
    public function ensureProductHasToken($productId)
    {
        $product = Product::findOrFail($productId);

        if (empty($product->qr_token)) {
            $product->update([
                // Format: FBR-RANDOM-ID
                'qr_token' => 'FBR-' . Str::upper(Str::random(10)) . '-' . $product->id
            ]);
        }

        return $product->qr_token;
    }
    /**
     * Menampilkan halaman cetak label QR Master Produk
     */
    public function printProductQr($productId)
    {
        // Gunakan fungsi helper di atas untuk memastikan token tersedia
        $this->ensureProductHasToken($productId);

        $product = Product::findOrFail($productId);

        // Generate URL untuk di-scan oleh PublicScanController
        $urlScan = route('scan.produk', $product->qr_token);

        return view('inbound.print_label_master', compact('product', 'urlScan'));
    }
}
