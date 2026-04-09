<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicScanController extends Controller
{
    public function show($token)
    {
        $product = Product::with(['stok_rak.rak', 'unit'])
            ->where('qr_token', $token)
            ->firstOrFail();

        $totalStokGudang = $product->stok_rak->sum('qty');

        return view('public.view_hasil_scan', compact('product', 'totalStokGudang'));
    }
}
