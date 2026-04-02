<?php

namespace App\Http\Controllers;

use App\Models\MasterProductionSchedule;
use App\Models\Product;
use App\Models\BomHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MpsController extends Controller
{
    // FR14: Halaman Daftar Rencana Produksi
    public function index()
    {
        $schedules = MasterProductionSchedule::with(['product', 'bom'])->latest()->get();
        return view('mps.index', compact('schedules'));
    }

    // Menampilkan form input rencana produksi
    public function create()
    {
        // Hanya ambil Finished Good yang sudah punya BOM yang AKTIF
        $finishedGoods = Product::where('type', 'Finished Good')
            ->whereHas('boms', function ($query) {
                $query->where('is_active', true);
            })->get();

        return view('mps.create', compact('finishedGoods'));
    }

    // Simpan Rencana Produksi
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty_plan' => 'required|numeric|min:1',
            'target_date' => 'required|date',
        ]);

        // Cari BOM yang aktif untuk produk ini
        $activeBom = BomHeader::where('product_id', $request->product_id)
            ->where('is_active', true)
            ->first();

        MasterProductionSchedule::create([
            'mps_code' => 'MPS-' . date('Ymd') . '-' . rand(100, 999),
            'product_id' => $request->product_id,
            'bom_header_id' => $activeBom->id,
            'qty_plan' => $request->qty_plan,
            'target_date' => $request->target_date,
            'status' => 'Draft' // Masih draft, belum di-kalkulasi MRP
        ]);

        return redirect()->route('mps.index')->with('success', 'Rencana produksi berhasil ditambahkan!');
    }

    // ========================================================================
    // FR15 & FR16: INI ADALAH CORE LOGIC MRP (Menghitung Shortage per Tanggal)
    // ========================================================================
    public function calculateMrp(Request $request)
    {
        // Kita butuh input tanggal dari user (Kalkulasi untuk hari apa?)
        $targetDate = $request->input('target_date', date('Y-m-d'));

        // 1. Ambil semua Rencana Produksi di tanggal tersebut yang statusnya belum selesai
        $plans = MasterProductionSchedule::with('bom.bomDetails.material')
            ->where('target_date', $targetDate)
            ->whereIn('status', ['Draft', 'Calculated'])
            ->get();

        if ($plans->isEmpty()) {
            return back()->with('info', 'Tidak ada rencana produksi pada tanggal tersebut.');
        }

        $materialRequirements = []; // Array untuk menampung gabungan kebutuhan material

        // 2. Looping setiap rencana produksi untuk memecah resep (BOM Explosion)
        foreach ($plans as $plan) {
            foreach ($plan->bom->bomDetails as $detail) {
                $materialId = $detail->material_id;
                // Rumus: Kebutuhan BOM x Target Jumlah Produksi FG
                $qtyNeeded = $detail->quantity * $plan->qty_plan;

                if (!isset($materialRequirements[$materialId])) {
                    $materialRequirements[$materialId] = [
                        'material' => $detail->material,
                        'total_gross_req' => 0, // Total Kebutuhan Kotor
                        'current_stock' => $detail->material->stock_quantity,
                    ];
                }

                // GABUNGKAN KEBUTUHAN (Ini kunci agar RM yang sama numpuk jumlahnya)
                $materialRequirements[$materialId]['total_gross_req'] += $qtyNeeded;
            }
        }

        // 3. Bandingkan dengan Stok Gudang untuk mencari Shortage (Netting)
        $shortageList = [];
        foreach ($materialRequirements as $matId => $data) {
            // Net Requirement = Total Kebutuhan - Stok Saat Ini
            $shortage = $data['total_gross_req'] - $data['current_stock'];

            // Jika hasilnya positif (Kekurangan material)
            if ($shortage > 0) {
                $shortageList[] = [
                    'material_id' => $matId,
                    'sku' => $data['material']->sku,
                    'name' => $data['material']->name,
                    'stock' => $data['current_stock'],
                    'needed' => $data['total_gross_req'],
                    'shortage' => $shortage, // INI YANG HARUS DI PO!
                    'unit' => $data['material']->unit->symbol ?? ''
                ];
            }
        }

        // Update status MPS menjadi Calculated
        MasterProductionSchedule::where('target_date', $targetDate)
            ->where('status', 'Draft')
            ->update(['status' => 'Calculated']);

        // Kembalikan hasilnya ke view khusus hasil MRP
        return view('mps.mrp_result', compact('targetDate', 'plans', 'shortageList', 'materialRequirements'));
    }
}
