<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\MasterProductionSchedule;
use App\Models\Product;
use App\Models\BomHeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkOrderController extends Controller
{
    // FR20: Menampilkan List Status SPK
    public function index()
    {
        $workOrders = WorkOrder::with(['product', 'mps'])->latest()->get();
        return view('work_orders.index', compact('workOrders'));
    }

    // FR17 & FR18: Form Buat/Jadwalkan SPK
    public function create(Request $request)
    {
        $selectedMps = null;
        if ($request->has('mps_id')) {
            $selectedMps = MasterProductionSchedule::with('product', 'bom')->find($request->mps_id);
        }

        // AMBIL HANYA MPS YANG STATUSNYA 'Calculated' DAN BELUM PUNYA SPK
        $mpsList = MasterProductionSchedule::with('product')
            ->where('status', 'Calculated')
            ->doesntHave('workOrder')
            ->get();

        return view('work_orders.create', compact('mpsList', 'selectedMps'));
    }

    public function store(Request $request)
    {
        // Validasi: mps_id SEKARANG WAJIB (REQUIRED)
        $request->validate([
            'mps_id' => 'required|exists:master_production_schedules,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Tarik data MPS-nya
        $mps = MasterProductionSchedule::findOrFail($request->mps_id);

        // Cari Resep Aktif untuk produk di MPS tersebut
        $bom = BomHeader::where('product_id', $mps->product_id)->where('is_active', true)->firstOrFail();

        DB::beginTransaction();
        try {
            $wo = WorkOrder::create([
                'wo_number' => 'SPK-' . date('Ymd') . '-' . rand(100, 999),
                'mps_id' => $mps->id,
                'product_id' => $mps->product_id, // Murni ditarik dari MPS, user tidak bisa manipulasi
                'bom_id' => $bom->id,
                'qty_target' => $mps->qty_plan,   // Murni ditarik dari MPS
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'Scheduled',
                'notes' => $request->notes,
            ]);

            // Update status MPS menjadi Scheduled
            $mps->update(['status' => 'Scheduled']);

            DB::commit();
            return redirect()->route('work-orders.index')->with('success', 'Surat Perintah Kerja (SPK) berhasil dijadwalkan berdasarkan MPS!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat SPK: ' . $e->getMessage());
        }
    }

    // Detail SPK
    public function show($id)
    {
        $wo = WorkOrder::with(['product.unit', 'bom.bomDetails.material.unit', 'mps', 'progress.user', 'userStarted', 'userCompleted'])->findOrFail($id);
        return view('work_orders.show', compact('wo'));
    }

    // =========================================================================
    // FR19: LOGIKA BACKFLUSHING (Kurangi stok otomatis saat "On Process")
    // =========================================================================
    public function startProduction($id)
    {
        $wo = WorkOrder::with('bom.bomDetails.material')->findOrFail($id);

        if ($wo->status != 'Scheduled') return back()->with('error', 'Hanya SPK berstatus Scheduled yang bisa dimulai.');

        DB::beginTransaction();
        try {
            foreach ($wo->bom->bomDetails as $detail) {
                $material = $detail->material;
                $qtyNeeded = $detail->quantity * $wo->qty_target;

                if ($material->stock_quantity < $qtyNeeded) {
                    throw new \Exception("Stok material {$material->name} kurang! Butuh {$qtyNeeded}, hanya ada {$material->stock_quantity}.");
                }
                $material->stock_quantity -= $qtyNeeded;
                $material->save();
            }

            // Catat siapa yang memulai
            $wo->update(['status' => 'On Process', 'user_started_id' => auth()->id()]);

            DB::commit();
            return back()->with('success', 'Produksi Dimulai! Stok bahan baku telah dikurangi secara otomatis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memulai produksi: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // FR19: SELESAI PRODUKSI (Tambah stok FG otomatis saat "Completed")
    // =========================================================================
    public function finishProduction($id)
    {
        $wo = WorkOrder::with('product')->findOrFail($id);

        if ($wo->status != 'On Process') return back()->with('error', 'Hanya SPK On Process yang bisa diselesaikan.');

        DB::beginTransaction();
        try {
            // Jika masih ada sisa target yang belum dilaporkan, otomatis dilaporkan saat klik selesai
            $remaining = $wo->qty_target - $wo->qty_completed;
            if ($remaining > 0) {
                $fg = $wo->product;
                $fg->stock_quantity += $remaining;
                $fg->save();

                $wo->qty_completed += $remaining;

                \App\Models\WorkOrderProgress::create([
                    'work_order_id' => $wo->id,
                    'user_id' => auth()->id(),
                    'qty_reported' => $remaining,
                    'notes' => 'Auto-completed (Penutupan SPK)'
                ]);
            }

            // Ubah Status SPK & Catat Siapa yang menyelesaikan
            $wo->update(['status' => 'Completed', 'user_completed_id' => auth()->id()]);

            if ($wo->mps_id) {
                MasterProductionSchedule::where('id', $wo->mps_id)->update(['status' => 'Completed']);
            }

            DB::commit();
            return back()->with('success', 'Produksi Selesai dan SPK resmi ditutup!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyelesaikan produksi: ' . $e->getMessage());
        }
    }

    public function cancelProduction($id)
    {
        $wo = WorkOrder::with('bom.bomDetails.material')->findOrFail($id);

        // SPK yang sudah selesai atau sudah dibatalkan tidak boleh diutak-atik lagi
        if (in_array($wo->status, ['Completed', 'Canceled'])) {
            return back()->with('error', 'SPK ini sudah selesai atau dibatalkan, tidak dapat diubah lagi.');
        }

        DB::beginTransaction();
        try {
            $pesanTambahan = '';

            // Jika statusnya "On Process", berarti stok bahan baku sudah terlanjur dipotong.
            // Kita harus KEMBALIKAN stoknya (Reverse Backflushing).
            if ($wo->status == 'On Process') {
                foreach ($wo->bom->bomDetails as $detail) {
                    $material = $detail->material;
                    $qtyReturned = $detail->quantity * $wo->qty_target;

                    $material->stock_quantity += $qtyReturned; // Tambahkan kembali ke gudang
                    $material->save();
                }
                $pesanTambahan = ' Stok bahan baku telah dikembalikan ke gudang.';
            }

            // Ubah Status SPK menjadi Canceled
            $wo->update(['status' => 'Canceled']);

            // Kembalikan status MPS menjadi 'Calculated' agar bisa dijadwalkan ulang nantinya
            if ($wo->mps_id) {
                MasterProductionSchedule::where('id', $wo->mps_id)->update(['status' => 'Calculated']);
            }

            DB::commit();
            return back()->with('success', 'SPK berhasil dibatalkan!' . $pesanTambahan);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan SPK: ' . $e->getMessage());
        }
    }

    public function reportProgress(Request $request, $id)
    {
        $wo = WorkOrder::with('product')->findOrFail($id);

        $request->validate([
            'qty_today' => 'required|numeric|min:0.01'
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Log Progress
            \App\Models\WorkOrderProgress::create([
                'work_order_id' => $wo->id,
                'user_id' => auth()->id(),
                'qty_reported' => $request->qty_today,
                'notes' => $request->notes
            ]);

            // 2. Tambah Stok Barang Jadi (Partial Receipt)
            $fg = $wo->product;
            $fg->stock_quantity += $request->qty_today;
            $fg->save();

            // 3. Update Progress di SPK
            $wo->qty_completed += $request->qty_today;
            $wo->save();

            DB::commit();
            return back()->with('success', "Progress berhasil dicatat! {$request->qty_today} unit {$fg->name} telah masuk ke gudang.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mencatat progress: ' . $e->getMessage());
        }
    }
}
