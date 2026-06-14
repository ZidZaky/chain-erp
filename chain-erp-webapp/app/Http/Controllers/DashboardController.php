<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\MasterProductionSchedule;
use App\Models\QcInspection;
use App\Models\StockOpname;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        // 1. Summary Angka Cepat (Top Cards)
        $totalMaterials = Product::where('type', 'Raw Material')->count();
        $totalFG = Product::where('type', 'Finished Good')->count();

        // Menghitung PO yang sedang berjalan (Belum Selesai/Rejected)
        $activePOs = PurchaseOrder::whereIn('status', ['Draft', 'Submitted', 'Approved'])->count();

        // 2. Alert Stok Kritis (Bahan Baku yang stoknya <= min_stock)
        $lowStockItems = Product::where('type', 'Raw Material')
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->take(10)
            ->get();
        $lowStockCount = Product::where('type', 'Raw Material')
            ->whereColumn('stock_quantity', '<=', 'min_stock')
            ->count();

        // 3. Jadwal Produksi Terdekat (MPS)
        $upcomingMPS = MasterProductionSchedule::with('product')
            ->where('target_date', '>=', date('Y-m-d'))
            ->whereNotIn('status', ['Completed'])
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

        // 7. CEK SPK OVERDUE (Terlambat Selesai)
        $overdueSPKs = \App\Models\WorkOrder::with('product')
            ->whereNotIn('status', ['Completed', 'Cancelled'])
            ->whereNotNull('end_date')
            ->whereRaw('DATE(end_date) < CURDATE()')
            ->get();

        $recentSPKs = \App\Models\WorkOrder::with('product')->latest()->take(5)->get();


        // ==========================================
        // 8. DATA EKSKLUSIF MANAJER (Grafik QC & Approval)
        // ==========================================
        $pendingApprovalPO = 0;
        $pendingApprovalSO = 0;
        $qcDefectStats = [];

        if ($role == 'Manager' || $role == 'Admin') {
            // Hitung dokumen yang menunggu otorisasi Manager
            $pendingApprovalPO = PurchaseOrder::where('status', 'Submitted')->count();
            $pendingApprovalSO = StockOpname::where('status', 'Need Approval')->count();

            // Ekstrak data JSON Tally Sheet dari QC bulan ini
            $qcInspections = QcInspection::whereNotNull('defect_tallies')
                ->whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->get();

            foreach ($qcInspections as $qc) {
                $tallies = json_decode($qc->defect_tallies, true) ?? [];
                foreach ($tallies as $kriteria => $jumlah) {
                    if (!isset($qcDefectStats[$kriteria])) {
                        $qcDefectStats[$kriteria] = 0;
                    }
                    $qcDefectStats[$kriteria] += $jumlah;
                }
            }
            // Urutkan grafik dari alasan cacat terbanyak
            arsort($qcDefectStats);
        }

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
            'pendingApprovalPO',
            'pendingApprovalSO',
            'qcDefectStats'
        ));
    }
}
