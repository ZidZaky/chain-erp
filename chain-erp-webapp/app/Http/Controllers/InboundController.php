<?php

namespace App\Http\Controllers;

use App\Models\QcInspection;
use App\Models\InboundDelivery;
use App\Models\Product;
use App\Models\Rak;
use App\Models\PurchaseOrder;
use App\Models\WorkOrder;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InboundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inbounds = InboundDelivery::with([
            'product',
            'purchase_order.details.material', // Load item-item di dalam PO
            'work_order.product'               // Load produk di dalam WO
        ])->orderBy('created_at', 'desc')->get();

        return view('inbound.index', compact('inbounds'));
    }

    public function getReferenceData(Request $request)
    {
        $type = $request->type;

        try {
            // Ambil semua nomor referensi yang sudah ada di tabel inbound agar tidak diduplikasi
            $existingInbounds = InboundDelivery::pluck('reference_number')->toArray();

            if ($type === 'Purchase Order') {
                // Ambil PO yang Approved dan BELUM PERNAH di-inbound
                // ganti ke status selesai
                $data = PurchaseOrder::with('details.material')
                    ->where('status', 'Selesai')
                    ->whereNotIn('po_number', $existingInbounds)
                    ->get();
            } else {
                // Ambil WO yang Completed dan BELUM PERNAH di-inbound
                $data = WorkOrder::with('product')
                    ->where('status', 'Completed')
                    ->whereNotIn('wo_number', $existingInbounds)
                    ->get();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    //gak dipake soalnya udah otomatis, kecuali nanti revisi mau ditambah fitur buat manual
    public function create()
    {
        $products = Product::all();
        return view('inbound.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $type = $request->reference_type;
        $sourceId = $request->source_id;

        if ($type === 'Purchase Order') {
            $source = PurchaseOrder::findOrFail($sourceId);
            $refNumber = $source->po_number;
            $poId = $source->id;
            $woId = null;
            $productId = null; // PO memiliki banyak produk di tabel detail
            $expectedQty = null;
        } else {
            // PERBAIKAN UNTUK WORK ORDER
            $source = WorkOrder::findOrFail($sourceId);
            $refNumber = $source->wo_number;
            $woId = $source->id;
            $poId = null;

            // Ambil Qty Target dan Product ID langsung dari SPK/Work Order
            $productId = $source->product_id;
            $expectedQty = $source->qty_target;
        }

        if (InboundDelivery::where('reference_number', $refNumber)->exists()) {
            return back()->with('error', 'Nomor dokumen ini sudah pernah dikonfirmasi!');
        }

        InboundDelivery::create([
            'purchase_order_id' => $poId,
            'work_order_id' => $woId,
            'reference_number' => $refNumber,
            'reference_type' => $type,
            'product_id' => $productId,   // Mengisi product_id jika itu SPK
            'expected_qty' => $expectedQty, // Mengisi qty_target jika itu SPK
            'received_date' => $request->received_date ?? now(),
            'status' => 'Pending QC',
        ]);

        return redirect()->route('inbound.index')->with('success', 'Konfirmasi kedatangan berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inbound = InboundDelivery::with([
            'purchase_order.details.material',
            'work_order.product',
            'qc_inspections.user'
        ])->findOrFail($id);

        $raks = Rak::where('tipe_rak', 'Reguler')
            ->where('status', '!=', 'Penuh')
            ->get();

        return view('inbound.show', compact('inbound', 'raks'));
    }

    //akeh banget woy cek clean code, validation, error handling, transaksi database dll
    /**
     * FUNGSI UTAMA: Menangani alur request QC per Item
     */
    public function processQc(Request $request, $id)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'product_id' => 'required',
            'qty_pass' => 'required|numeric|min:0',
            'qty_reject' => 'required|numeric|min:0',
            'rak_id' => 'required|exists:rak,id',
        ]);

        DB::beginTransaction();
        try {
            $inbound = InboundDelivery::with(['purchase_order.details', 'work_order'])->findOrFail($id);
            $totalInput = $request->qty_pass + $request->qty_reject;

            // Perbaikan pengambilan Expected Qty
            if ($inbound->reference_type === 'Purchase Order') {
                $detail = $inbound->purchase_order->details()
                    ->where('material_id', $request->product_id)
                    ->first();

                if (!$detail) {
                    throw new \Exception("Produk tidak ditemukan dalam detail Purchase Order ini.");
                }
                $expected = $detail->qty_ordered;
            } else {
                // Untuk Work Order, ambil dari kolom expected_qty atau langsung dari relasi WO
                $expected = $inbound->expected_qty ?? ($inbound->work_order->qty_target ?? 0);
            }

            // Cek jika expected masih 0, maka ada data yang tidak sinkron
            if ($expected <= 0) {
                throw new \Exception("Gagal! Target Qty untuk referensi ini tidak ditemukan di sistem.");
            }

            if ($totalInput != $expected) {
                throw new \Exception("Gagal! Total Qty Lolos & Cacat ({$totalInput}) harus sama dengan Target Kedatangan ({$expected}). Tidak boleh kurang atau lebih.");
            }

            // 4. Simpan Riwayat QC (Pastikan user_id valid)
            $userId = auth()->id() ?? \App\Models\User::first()->id; // Ambil ID user pertama jika belum login

            QcInspection::create([
                'inbound_delivery_id' => $inbound->id,
                'product_id' => $request->product_id,
                'user_id' => $userId,
                'qty_pass' => $request->qty_pass,
                'qty_reject' => $request->qty_reject,
                'notes' => $request->notes,
            ]);

            // 5. Distribusi Stok
            if ($request->qty_pass > 0) {
                $errorKapasitas = $this->cekKapasitasRak($request->rak_id, $request->qty_pass);
                if ($errorKapasitas)
                    throw new \Exception($errorKapasitas);
                $this->updateStokRak($request->rak_id, $request->product_id, $request->qty_pass);
                // Pastikan produk punya token QR untuk dicetak nanti
                app(QrController::class)->ensureProductHasToken($request->product_id);
            }

            if ($request->qty_reject > 0) {
                $rakKarantina = Rak::where('tipe_rak', 'Karantina')->first();
                if (!$rakKarantina)
                    throw new \Exception('Rak Karantina belum dikonfigurasi di sistem!');
                $this->updateStokRak($rakKarantina->id, $request->product_id, $request->qty_reject);
            }

            $this->updateInboundStatus($inbound);

            DB::commit();
            return redirect()->route('inbound.show', $id)->with('success', 'Data QC Berhasil Disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            // Mengembalikan pesan error agar muncul di alert session
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Fungsi pembantu untuk update status Inbound secara otomatis
     */
    private function updateInboundStatus($inbound)
    {
        if ($inbound->reference_type === 'Purchase Order') {
            $totalItems = $inbound->purchase_order->details()->count();
            $inspectedItems = QcInspection::where('inbound_delivery_id', $inbound->id)->count();
        } else {
            $totalItems = 1; // Work Order biasanya single item
            $inspectedItems = QcInspection::where('inbound_delivery_id', $inbound->id)->count();
        }

        if ($inspectedItems >= $totalItems) {
            $inbound->update(['status' => 'Completed']);
        }
    }

    /**
     * PRIVATE METHODS (cek ketok clean code)
     */

    /**
     * Mengecek apakah total barang di-QC sama persis dengan barang datang
     */
    private function cekKesesuaianJumlahQc($qtyPass, $qtyReject, $expectedQty)
    {
        $totalQc = $qtyPass + $qtyReject;
        if ($totalQc != $expectedQty) {
            return "Validasi Gagal: Total barang lolos dan cacat ({$totalQc}) harus sama persis dengan jumlah kedatangan barang ({$expectedQty}).";
        }
        return null;
    }

    /**
     * Mengecek apakah rak yang dipilih masih cukup menampung barang lolos
     */
    private function cekKapasitasRak($rakId, $qtyPass)
    {
        $rak = Rak::findOrFail($rakId);
        $totalSaatIni = DB::table('stok_rak')->where('rak_id', $rak->id)->sum('qty');
        $sisaKapasitas = $rak->kapasitas - $totalSaatIni;

        if ($qtyPass > $sisaKapasitas) {
            return "Kapasitas Rak Tidak Mencukupi! {$rak->nama_rak} hanya memiliki sisa ruang untuk {$sisaKapasitas} unit, sedangkan barang yang akan dimasukkan berjumlah {$qtyPass} unit.";
        }
        return null;
    }

    /**
     * Menjalankan seluruh proses penyimpanan database dengan aman (DB Transaction)
     */
    private function eksekusiTransaksiQc($inbound, $request)
    {
        DB::beginTransaction();
        try {
            // Simpan history QC
            QcInspection::create([
                'inbound_delivery_id' => $inbound->id,
                'qty_pass' => $request->qty_pass,
                'qty_reject' => $request->qty_reject,
                'notes' => $request->notes,
            ]);

            // Ubah status Inbound
            $inbound->update(['status' => 'Completed']);

            // Tambahkan stok ke rak jika ada barang lolos
            if ($request->qty_pass > 0) {
                app(QrController::class)->ensureProductHasToken($inbound->product_id);
                $this->updateStokRak($request->rak_id, $inbound->product_id, $request->qty_pass);
            }

            DB::commit();
            return redirect()->route('inbound.index')->with('success', 'QC Selesai! Barang yang lolos berhasil disimpan ke Rak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['Terjadi kesalahan sistem database: ' . $e->getMessage()]);
            // dd($e->getMessage(), $e->getTraceAsString());
        }
    }

    /**
     * Menambah qty barang ke dalam tabel pivot rak dan mengubah status rak jika penuh
     */
    private function updateStokRak($rakId, $productId, $qty)
    {
        $rak = Rak::findOrFail($rakId);

        // Update atau Create stok di pivot table
        $stok = $rak->stok_rak()->where('product_id', $productId)->first();
        if ($stok) {
            $stok->increment('qty', $qty);
        } else {
            $rak->stok_rak()->create([
                'product_id' => $productId,
                'qty' => $qty
            ]);
        }

        // UPDATE STATUS RAK & ALERT
        $totalSkrg = $rak->total_qty;
        $persentase = ($totalSkrg / $rak->kapasitas) * 100;

        if ($totalSkrg >= $rak->kapasitas) {
            $rak->update(['status' => 'Penuh']);
        } elseif ($persentase >= 90) {
            $rak->update(['status' => 'Hampir Penuh']);
        } else {
            $rak->update(['status' => 'Tersedia']);
        }
    }

    public function printReport($id)
    {
        // Mengambil data inbound beserta relasi inspeksi, produk, dan user (pemeriksa)
        $inbound = InboundDelivery::with([
            'purchase_order.supplier',
            'work_order.product',
            'qc_inspections.product',
            'qc_inspections.user' // Pastikan relasi user ada di model QcInspection
        ])->findOrFail($id);

        return view('inbound.report_print', compact('inbound'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
