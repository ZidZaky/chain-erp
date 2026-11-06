<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkOrder;
use App\Models\PurchaseOrder;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type;
        // Jika tidak ada tanggal, default-kan ke awal & akhir bulan ini
        $fromDate = $request->from_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $toDate = $request->to_date ?: Carbon::now()->endOfMonth()->format('Y-m-d');
        $results = null;

        if ($type && $fromDate && $toDate) {
            $results = $this->getData($type, $fromDate, $toDate);
        }

        return view('reports.index', compact('results', 'type', 'fromDate', 'toDate'));
    }

    private function getData($type, $from, $to)
    {
        $from = Carbon::parse($from)->startOfDay();
        $to = Carbon::parse($to)->endOfDay();

        switch ($type) {
            case 'material':
                /**
                 * Logika: Rangkuman Penggunaan Material + Pengecekan Stok Kritis
                 * Kita gabungkan idemu (total_used) dengan peringatan min_stock
                 */
                return DB::table('work_orders')
                    ->join('bom_details', 'work_orders.bom_id', '=', 'bom_details.bom_header_id')
                    ->join('products', 'bom_details.material_id', '=', 'products.id')
                    ->join('units', 'products.unit_id', '=', 'units.id')
                    ->select(
                        'products.sku',
                        'products.name as material_name',
                        'products.stock_quantity as current_stock',
                        'products.min_stock', // <-- WAJIB DITAMBAHKAN UNTUK VIEW BARU
                        'units.symbol as unit_symbol',
                        DB::raw('SUM(bom_details.quantity * work_orders.qty_completed) as total_used')
                    )
                    ->whereBetween('work_orders.updated_at', [$from, $to])
                    ->whereIn('work_orders.status', ['On Process', 'Completed'])
                    ->groupBy('products.id', 'products.sku', 'products.name', 'products.stock_quantity', 'products.min_stock', 'units.symbol')
                    ->orderBy('total_used', 'desc')
                    ->get();

            case 'production':
                // HILANGKAN where('status', 'Completed')
                // Agar SPK yang 'Scheduled' atau 'On Process' tapi melewati tanggal (Overdue) bisa terlacak di Laporan
                return WorkOrder::with(['product.unit'])
                    ->whereBetween('start_date', [$from, $to])
                    ->orderBy('start_date', 'desc')
                    ->get();

            case 'purchase':
                // Laporan PO (Sesuai dengan yang ada, tinggal di-order dari yang terbaru)
                return PurchaseOrder::with('supplier')
                    ->whereBetween('order_date', [$from, $to])
                    ->orderBy('order_date', 'desc')
                    ->get();

            default:
                return null;
        }
    }
}
