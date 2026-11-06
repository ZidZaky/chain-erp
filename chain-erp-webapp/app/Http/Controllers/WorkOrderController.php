<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\MasterProductionSchedule;
use App\Models\Product;
use App\Models\BomHeader;
use App\Models\Rak;
use App\Models\StokRak;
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
        ], [
            'mps_id.required' => 'Jadwal Produksi (MPS) wajib dipilih.',
            'mps_id.exists' => 'Jadwal Produksi (MPS) tidak ditemukan.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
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

        $raks = Rak::where('tipe_rak', 'Reguler')
            ->where('status', '!=', 'Penuh')
            ->get();

        // Ambil stok dari rak untuk tiap material yang dibutuhkan
        $materialIds = $wo->bom->bomDetails->pluck('material_id');
        $stokRaks = StokRak::with('rak')
            ->whereIn('product_id', $materialIds)
            ->where('qty', '>', 0)
            ->get()
            ->groupBy('product_id');

        return view('work_orders.show', compact('wo', 'raks', 'stokRaks'));
    }

    // =========================================================================
    // FR19: LOGIKA BACKFLUSHING (Kurangi stok otomatis saat "On Process")
    // =========================================================================
    public function startProduction(Request $request, $id)
    {
        $wo = WorkOrder::with('bom.bomDetails.material')->findOrFail($id);

        if ($wo->status != 'Scheduled') return back()->with('error', 'Hanya SPK berstatus Scheduled yang bisa dimulai.');

        $picks = $request->input('picks', []);

        DB::beginTransaction();
        try {
            foreach ($wo->bom->bomDetails as $detail) {
                $material = $detail->material;
                $qtyNeeded = $detail->quantity * $wo->qty_target;

                $pickedQtys = $picks[$material->id] ?? [];
                $totalPicked = array_sum($pickedQtys);

                // Validasi jumlah yang di-pick (mengizinkan toleransi float kecil)
                if (abs($totalPicked - $qtyNeeded) > 0.001) {
                    throw new \Exception("Total pengambilan untuk material {$material->name} harus sebesar {$qtyNeeded}, namun yang dipilih {$totalPicked}.");
                }

                // Potong stok dari Rak yang dipilih user
                foreach ($pickedQtys as $rakId => $qtyToDeduct) {
                    if ($qtyToDeduct <= 0) continue;

                    $stokRak = StokRak::where('product_id', $material->id)->where('rak_id', $rakId)->first();

                    if (!$stokRak || $stokRak->qty < $qtyToDeduct) {
                        throw new \Exception("Stok {$material->name} di rak yang dipilih tidak mencukupi atau tidak ditemukan.");
                    }

                    $stokRak->qty -= $qtyToDeduct;
                    $stokRak->save();
                }
            }

            // Catat siapa yang memulai
            $wo->update(['status' => 'On Process', 'user_started_id' => auth()->id()]);

            DB::commit();
            return back()->with('success', 'Produksi Dimulai! Stok bahan baku telah dikurangi dari rak sesuai pilihan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memulai produksi: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // FR19: SELESAI PRODUKSI (Tambah stok FG otomatis saat "Completed")
    // =========================================================================
    public function finishProduction(Request $request, $id)
    {
        $wo = WorkOrder::with('product')->findOrFail($id);

        if ($wo->status != 'On Process') return back()->with('error', 'Hanya SPK On Process yang bisa diselesaikan.');

        DB::beginTransaction();
        try {
            // Jika masih ada sisa target yang belum dilaporkan, otomatis dilaporkan saat klik selesai
            $remaining = $wo->qty_target - $wo->qty_completed;
            if ($remaining > 0) {
                $fg = $wo->product;

                // Cari rak default jika form dikirim tanpa pilihan rak, atau rak pertama
                $rakId = $request->rak_id;
                if (!$rakId) {
                    $defaultRak = Rak::where('tipe_rak', 'Reguler')->where('status', '!=', 'Penuh')->first();
                    if (!$defaultRak) throw new \Exception("Tidak ada rak tersedia untuk menyimpan sisa barang jadi.");
                    $rakId = $defaultRak->id;
                }

                $this->updateStokRak($rakId, $fg->id, $remaining);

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
                $defaultRak = Rak::where('tipe_rak', 'Reguler')->where('status', '!=', 'Penuh')->first();

                if (!$defaultRak) {
                    throw new \Exception("Tidak ada rak tersedia untuk mengembalikan bahan baku.");
                }

                foreach ($wo->bom->bomDetails as $detail) {
                    $material = $detail->material;
                    $qtyReturned = $detail->quantity * $wo->qty_target;

                    // Kembalikan ke rak default
                    $this->updateStokRak($defaultRak->id, $material->id, $qtyReturned);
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

        if ($wo->status !== 'On Process') {
            return back()->with('error', 'Laporan progress hanya dapat dilakukan pada SPK yang berstatus On Process.');
        }

        $sisaTarget = $wo->qty_target - $wo->qty_completed;
        if ($sisaTarget <= 0) {
            return back()->with('error', 'Target produksi SPK sudah tercapai, tidak dapat melaporkan progress tambahan.');
        }

        $request->validate([
            'qty_today' => 'required|numeric|min:0.01|max:' . $sisaTarget,
            'rak_id' => 'required|exists:rak,id'
        ], [
            'qty_today.required' => 'Kuantitas selesai hari ini wajib diisi.',
            'qty_today.numeric' => 'Kuantitas harus berupa angka.',
            'qty_today.min' => 'Kuantitas minimal adalah 0.01.',
            'qty_today.max' => "Kuantitas selesai hari ini ({$request->qty_today}) melebihi sisa target ({$sisaTarget} unit).",
            'rak_id.required' => 'Rak penyimpanan wajib dipilih.',
            'rak_id.exists' => 'Rak penyimpanan yang dipilih tidak valid.'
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

            // 2. Tambah Stok Barang Jadi ke Rak
            $this->updateStokRak($request->rak_id, $wo->product_id, $request->qty_today);

            // 3. Update Progress di SPK
            $wo->qty_completed += $request->qty_today;
            $wo->save();

            DB::commit();
            return back()->with('success', "Progress berhasil dicatat! {$request->qty_today} unit {$wo->product->name} telah masuk ke rak yang dipilih.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mencatat progress: ' . $e->getMessage());
        }
    }

    /**
     * Helper untuk menambah stok ke Rak tertentu
     */
    private function updateStokRak($rakId, $productId, $qty)
    {
        $rak = Rak::findOrFail($rakId);

        $stok = $rak->stok_rak()->where('product_id', $productId)->first();
        if ($stok) {
            $stok->qty += $qty;
            $stok->save();
        } else {
            $rak->stok_rak()->create([
                'product_id' => $productId,
                'qty' => $qty
            ]);
        }

        // Update status rak jika diperlukan
        $totalSkrg = $rak->total_qty ?? $rak->stok_rak()->sum('qty');
        $persentase = ($totalSkrg / $rak->kapasitas) * 100;

        if ($totalSkrg >= $rak->kapasitas) {
            $rak->update(['status' => 'Penuh']);
        } elseif ($persentase >= 90) {
            $rak->update(['status' => 'Hampir Penuh']);
        } else {
            $rak->update(['status' => 'Tersedia']);
        }
    }
}
