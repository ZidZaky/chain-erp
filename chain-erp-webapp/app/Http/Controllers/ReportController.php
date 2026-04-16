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
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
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
                 * Logika: Rangkuman Penggunaan Material
                 * Kita join WorkOrder -> BOM -> BOM Detail
                 * Lalu SUM(quantity_bom * qty_target_spk)
                 */
                return DB::table('work_orders')
                    ->join('bom_details', 'work_orders.bom_id', '=', 'bom_details.bom_header_id')
                    ->join('products', 'bom_details.material_id', '=', 'products.id')
                    ->join('units', 'products.unit_id', '=', 'units.id')
                    ->select(
                        'products.name as material_name',
                        'products.stock_quantity as current_stock',
                        'units.symbol as unit_symbol',
                        DB::raw('SUM(bom_details.quantity * work_orders.qty_target) as total_used')
                    )
                    ->whereBetween('work_orders.updated_at', [$from, $to])
                    ->whereIn('work_orders.status', ['On Process', 'Completed'])
                    ->groupBy('products.id', 'products.name', 'products.stock_quantity', 'units.symbol')
                    // Urutkan dari yang paling banyak digunakan (paling sering habis)
                    ->orderBy('total_used', 'desc')
                    ->get();

            case 'production':
                return WorkOrder::with(['product.unit'])
                    ->whereBetween('updated_at', [$from, $to])
                    ->where('status', 'Completed')
                    ->get();

            case 'purchase':
                return PurchaseOrder::with('supplier')
                    ->whereBetween('order_date', [$from, $to])
                    ->get();

            default:
                return null;
        }
    }
}
