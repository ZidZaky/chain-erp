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
            'qty_plan' => 'required|numeric|min:1|lt:10000000000000',
            'target_date' => 'required|date|after_or_equal:today',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'qty_plan.required' => 'Kuantitas rencana wajib diisi.',
            'qty_plan.numeric' => 'Kuantitas rencana harus berupa angka.',
            'qty_plan.min' => 'Kuantitas rencana minimal adalah 1.',
            'qty_plan.lt' => 'Kuantitas rencana tidak boleh melebihi 14 digit.',
            'target_date.required' => 'Target tanggal produksi wajib diisi.',
            'target_date.date' => 'Format target tanggal produksi tidak valid.',
            'target_date.after_or_equal' => 'Target tanggal produksi tidak boleh tanggal yang sudah lewat.',
        ]);

        try {
            // Cari BOM yang aktif untuk produk ini
            $activeBom = BomHeader::where('product_id', $request->product_id)
                ->where('is_active', true)
                ->first();

            if (!$activeBom) {
                return back()->withInput()->with('error', 'Produk yang dipilih tidak memiliki Resep (BOM) yang aktif. Aktifkan BOM terlebih dahulu.');
            }

            MasterProductionSchedule::create([
                'mps_code' => 'MPS-' . date('YmdHis') . '-' . rand(100, 999),
                'product_id' => $request->product_id,
                'bom_header_id' => $activeBom->id,
                'qty_plan' => $request->qty_plan,
                'target_date' => $request->target_date,
                'status' => 'Draft' // Masih draft, belum di-kalkulasi MRP
            ]);

            return redirect()->route('mps.index')->with('success', 'Rencana produksi berhasil ditambahkan!');
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan rencana produksi (Duplikat data atau kesalahan database). Silakan coba lagi.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $mps = MasterProductionSchedule::findOrFail($id);

        // Hanya MPS dengan status Draft yang bisa diedit
        if ($mps->status !== 'Draft') {
            return redirect()->route('mps.index')->with('error', 'Hanya rencana dengan status DRAFT yang bisa diubah.');
        }

        $finishedGoods = Product::where('type', 'Finished Good')
            ->whereHas('boms', function ($query) {
                $query->where('is_active', true);
            })->get();

        return view('mps.edit', compact('mps', 'finishedGoods'));
    }

    public function update(Request $request, $id)
    {
        $mps = MasterProductionSchedule::findOrFail($id);

        if ($mps->status !== 'Draft') {
            return redirect()->route('mps.index')->with('error', 'Hanya rencana dengan status DRAFT yang bisa diubah.');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty_plan' => 'required|numeric|min:1|lt:10000000000000',
            'target_date' => 'required|date|after_or_equal:today',
        ], [
            'qty_plan.lt' => 'Kuantitas rencana tidak boleh melebihi 14 digit.',
            'target_date.after_or_equal' => 'Target tanggal produksi tidak boleh tanggal yang sudah lewat.',
        ]);

        try {
            $activeBom = BomHeader::where('product_id', $request->product_id)
                ->where('is_active', true)
                ->first();

            if (!$activeBom) {
                return back()->withInput()->with('error', 'Produk yang dipilih tidak memiliki Resep (BOM) yang aktif. Aktifkan BOM terlebih dahulu.');
            }

            $mps->update([
                'product_id' => $request->product_id,
                'bom_header_id' => $activeBom->id,
                'qty_plan' => $request->qty_plan,
                'target_date' => $request->target_date,
            ]);

            return redirect()->route('mps.index')->with('success', 'Rencana produksi berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $mps = MasterProductionSchedule::findOrFail($id);

        if ($mps->status === 'Canceled') {
            return back()->with('error', 'Rencana produksi ini sudah pernah dibatalkan.');
        }

        if (in_array($mps->status, ['Scheduled', 'Completed'])) {
            return back()->with('error', 'Rencana yang sudah dijadwalkan menjadi SPK (Scheduled) atau Selesai (Completed) tidak dapat dibatalkan.');
        }

        // Status 'Draft' maupun 'Calculated' dapat dibatalkan menjadi 'Canceled'
        $mps->update(['status' => 'Canceled']);

        return redirect()->route('mps.index')->with('success', 'Rencana produksi (' . $mps->mps_code . ') berhasil dibatalkan.');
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

        // 2. Kalkulasi "Reserved Stock" (Stok yang sudah dibooking oleh jadwal produksi antara hari ini dan sebelum target_date)
        $reservedPlans = MasterProductionSchedule::where('target_date', '>=', now()->toDateString())
            ->where('target_date', '<', $targetDate)
            ->whereIn('status', ['Calculated', 'Scheduled'])
            ->orderBy('target_date', 'asc')
            ->get();

        $reservedRequirements = [];
        $reservedDetails = []; // Untuk ditampilkan di view, dari mana reserved berasal

        foreach ($reservedPlans as $plan) {
            // Jika Scheduled, pastikan WorkOrder-nya belum On Process
            if ($plan->status == 'Scheduled') {
                $wo = \App\Models\WorkOrder::where('mps_id', $plan->id)->first();
                if ($wo && in_array($wo->status, ['On Process', 'Completed', 'Canceled'])) {
                    continue; // Stok sudah dipotong fisik atau batal, jadi jangan dihitung sebagai booking
                }
            }

            $tempReq = [];
            $this->explodeBom($plan->product_id, $plan->qty_plan, $tempReq);

            foreach ($tempReq as $matId => $req) {
                if (!isset($reservedRequirements[$matId])) {
                    $reservedRequirements[$matId] = [
                        'gross_req' => 0,
                    ];
                }
                $reservedRequirements[$matId]['gross_req'] += $req['gross_req'];

                if (!isset($reservedDetails[$matId])) {
                    $reservedDetails[$matId] = [];
                }
                $reservedDetails[$matId][] = [
                    'mps_code' => $plan->mps_code,
                    'date' => $plan->target_date,
                    'qty' => $req['gross_req']
                ];
            }
        }

        // 3. Kalkulasi Kebutuhan Kotor (Gross Requirements) untuk target_date ini
        $targetRequirements = [];
        $targetDetails = []; // Untuk breakdown kebutuhan per plan di hari H
        foreach ($plans as $plan) {
            $tempReq = [];
            $this->explodeBom($plan->product_id, $plan->qty_plan, $tempReq);

            foreach ($tempReq as $matId => $req) {
                if (!isset($targetRequirements[$matId])) {
                    $targetRequirements[$matId] = [
                        'material' => $req['material'],
                        'gross_req' => 0,
                    ];
                }
                $targetRequirements[$matId]['gross_req'] += $req['gross_req'];

                if (!isset($targetDetails[$matId])) {
                    $targetDetails[$matId] = [];
                }
                $targetDetails[$matId][] = [
                    'mps_code' => $plan->mps_code,
                    'product_name' => $plan->product->name,
                    'qty' => $req['gross_req']
                ];
            }
        }

        // 4. Bandingkan dengan Stok Gudang dan Reserved Stock (Netting dengan PAB)
        $materialRequirements = [];
        $shortageList = [];

        foreach ($targetRequirements as $matId => $req) {
            $material = $req['material'];
            $grossReq = $req['gross_req'];

            $currentStock = $material->stock_quantity;
            $reservedStock = $reservedRequirements[$matId]['gross_req'] ?? 0;

            // PAB = Stok Aktual saat ini dikurangi stok yang sudah dipesan hari sebelumnya
            $pab = $currentStock - $reservedStock;

            // Shortage dihitung jika kebutuhan lebih besar dari PAB
            $shortage = $grossReq - $pab;

            $materialRequirements[$matId] = [
                'material' => $material,
                'total_gross_req' => $grossReq,
                'current_stock' => $currentStock,
                'reserved_stock' => $reservedStock,
                'pab' => $pab,
                'target_details' => $targetDetails[$matId] ?? [],
                'reserved_details' => $reservedDetails[$matId] ?? [],
            ];

            if ($shortage > 0) {
                $shortageList[] = [
                    'material_id' => $matId,
                    'sku' => $material->sku,
                    'name' => $material->name,
                    'stock' => $currentStock,
                    'needed' => $grossReq,
                    'shortage' => $shortage,
                    'unit' => $material->unit->symbol ?? ''
                ];
            }
        }

        // Update status MPS menjadi Calculated
        MasterProductionSchedule::where('target_date', $targetDate)
            ->where('status', 'Draft')
            ->update(['status' => 'Calculated']);

        // Kembalikan hasilnya ke view khusus hasil MRP
        return view('mps.mrp_result', compact('targetDate', 'plans', 'shortageList', 'materialRequirements', 'reservedPlans'));
    }

    /**
     * Membongkar struktur BOM secara rekursif (Multi-tier BOM Explosion).
     * Jika material tersebut ternyata punya BOM aktif, akan dibongkar lagi sampai ke akar.
     */
    private function explodeBom($productId, $qtyNeeded, &$requirements)
    {
        $bom = \App\Models\BomHeader::with('bomDetails.material.unit')
            ->where('product_id', $productId)
            ->where('is_active', true)
            ->first();

        if ($bom && $bom->bomDetails->count() > 0) {
            // Ini adalah sub-assembly (memiliki BOM Aktif), telusuri ke bawah
            foreach ($bom->bomDetails as $detail) {
                $requiredQty = $detail->quantity * $qtyNeeded;
                $this->explodeBom($detail->material_id, $requiredQty, $requirements);
            }
        } else {
            // Ini adalah level paling bawah (Raw Material)
            if (!isset($requirements[$productId])) {
                $material = \App\Models\Product::with('unit')->find($productId);
                $requirements[$productId] = [
                    'material' => $material,
                    'gross_req' => 0
                ];
            }
            $requirements[$productId]['gross_req'] += $qtyNeeded;
        }
    }
}
