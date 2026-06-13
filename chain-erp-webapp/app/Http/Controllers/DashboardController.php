<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\MasterProductionSchedule;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Summary Angka Cepat (Top Cards)
        $totalMaterials = Product::where('type', 'Raw Material')->count();
        $totalFG = Product::where('type', 'Finished Good')->count();

        // Menghitung PO yang sedang berjalan (Belum Selesai/Rejected)
        $activePOs = PurchaseOrder::whereIn('status', ['Draft', 'Submitted', 'Approved'])->count();

        // 2. Alert Stok Kritis (Bahan Baku yang stoknya <= min_stock)
        $lowStockItems = Product::where('type', 'Raw Material')
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->take(10) // Ambil 10 teratas
            ->get();
        $lowStockCount = Product::where('type', 'Raw Material')
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->count();

        // 3. Jadwal Produksi Terdekat (MPS)
        $upcomingMPS = MasterProductionSchedule::with('product')
            ->where('target_date', '>=', date('Y-m-d'))
            ->whereNotIn('status', ['Completed']) // Tampilkan yang belum selesai
            ->orderBy('target_date', 'asc')
            ->take(5)
            ->get();

        // 4. Pembelian Terakhir (PO Terakhir)
        $recentPOs = PurchaseOrder::with('supplier')->latest()->take(5)->get();

        // 5. ANTREAN QC (KHUSUS STAFF QC)
        $pendingInbounds = \App\Models\InboundDelivery::where('status', 'Pending QC')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        $pendingInboundCount = \App\Models\InboundDelivery::where('status', 'Pending QC')->count();

        // 6. CEK PO OVERDUE (Terlambat Tiba)
        $overduePOs = PurchaseOrder::with('supplier')
            ->whereIn('status', ['Submitted', 'Approved', 'On Delivery'])
            ->whereNotNull('expected_delivery_date')
            ->whereRaw('DATE(expected_delivery_date) < CURDATE()')
            ->get();

        // 7. CEK SPK OVERDUE (Terlambat Selesai) - TAMBAHKAN KODE INI
        $overdueSPKs = \App\Models\WorkOrder::with('product')
            ->whereNotIn('status', ['Completed', 'Cancelled']) // Cari yang belum selesai / belum dibatalkan
            ->whereNotNull('end_date')
            ->whereRaw('DATE(end_date) < CURDATE()')
            ->get();

        $recentSPKs = \App\Models\WorkOrder::with('product')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalMaterials',
            'totalFG',
            'activePOs',
            'lowStockCount',
            'lowStockItems',
            'upcomingMPS',
            'recentPOs',
            'pendingInbounds',
            'pendingInboundCount',
            'overduePOs',
            'overdueSPKs',
            'recentSPKs',
        ));
    }
}
