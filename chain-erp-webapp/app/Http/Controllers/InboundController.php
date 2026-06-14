<?php

namespace App\Http\Controllers;

use App\Models\QcInspection;
use App\Models\InboundDelivery;
use App\Models\Product;
use App\Models\Rak;
use App\Models\PurchaseOrder;
use App\Models\WorkOrder;
use App\Models\SuratJalan;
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
        // 1. Data Khusus Penerimaan Eksternal (Supplier / Surat Jalan)
        $inboundsSupplier = InboundDelivery::with(['surat_jalan.purchaseOrders.details.material'])
            ->where('reference_type', 'Surat Jalan')
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Data Khusus Penerimaan Internal (Pabrik / Work Order)
        $inboundsProduction = InboundDelivery::with(['work_order.product'])
            ->where('reference_type', 'Work Order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('inbound.index', compact('inboundsSupplier', 'inboundsProduction'));
    }

    public function getReferenceData(Request $request)
    {
        $type = $request->type;

        try {
            $existingInbounds = InboundDelivery::pluck('reference_number')->toArray();

            if ($type === 'Surat Jalan') {
                $data = SuratJalan::with('purchaseOrders.details.material')
                    // PERBAIKAN: Izinkan status On Delivery DAN Received untuk muncul
                    ->whereIn('status', ['On Delivery', 'Received'])
                    ->whereNotIn('sj_number', $existingInbounds)
                    ->get();
            } else {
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

        if ($type === 'Surat Jalan') {
            $source = SuratJalan::findOrFail($sourceId);
            $refNumber = $source->sj_number;
            $sjId = $source->id; // UBAH: pakai surat_jalan_id
            $woId = null;
            $productId = null;
            $expectedQty = null;
        } else {
            $source = WorkOrder::findOrFail($sourceId);
            $refNumber = $source->wo_number;
            $woId = $source->id;
            $sjId = null;
            $productId = $source->product_id;
            $expectedQty = $source->qty_target;
        }

        if (InboundDelivery::where('reference_number', $refNumber)->exists()) {
            return back()->with('error', 'Nomor dokumen ini sudah pernah dikonfirmasi!');
        }

        InboundDelivery::create([
            'surat_jalan_id' => $sjId, // UBAH: dari purchase_order_id ke surat_jalan_id
            'work_order_id' => $woId,
            'reference_number' => $refNumber,
            'reference_type' => $type,
            'product_id' => $productId,
            'expected_qty' => $expectedQty,
            'received_date' => $request->received_date ?? now(),
            'status' => 'Pending QC',
        ]);

        // UBAH: Otomatis ganti status SJ dan semua PO di dalamnya menjadi Diterima/Selesai
        if ($type === 'Surat Jalan') {
            $source->update(['status' => 'Received']);
            foreach ($source->purchaseOrders as $po) {
                $po->update(['status' => 'Selesai']);
            }
        }

        return redirect()->route('inbound.index')->with('success', 'Manifest Surat Jalan berhasil diterima. Silakan lanjut ke proses QC.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // UBAH: Relasi ditarik dari Surat Jalan
        $inbound = InboundDelivery::with([
            'surat_jalan.purchaseOrders.details.material',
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
        $request->validate([
            'product_id' => 'required',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
            'qty_pass' => 'required|numeric|min:0',
            'qty_reject' => 'required|numeric|min:0',
            'rak_id' => 'required|exists:rak,id',
            'notes' => 'nullable|string',
            'defect_tallies' => 'nullable|array'
        ]);

        DB::beginTransaction();
        try {
            $inbound = InboundDelivery::with(['surat_jalan.purchaseOrders.details', 'work_order'])->findOrFail($id);
            $totalInput = $request->qty_pass + $request->qty_reject;

            if ($request->qty_reject > 0 && empty(trim($request->notes))) {
                throw new \Exception("MAAF, INPUT BARANG CACAT WAJIB ADA NOTE! Anda harus mengisi Catatan QC untuk menjelaskan alasan penolakan.");
            }

            if ($inbound->reference_type === 'Surat Jalan') {
                $po = $inbound->surat_jalan->purchaseOrders->where('id', $request->purchase_order_id)->first();
                if (!$po)
                    throw new \Exception("Sistem Error: PO tidak ditemukan dalam Surat Jalan ini.");

                $detail = $po->details->where('material_id', $request->product_id)->first();
                if (!$detail)
                    throw new \Exception("Sistem Error: Produk tidak ditemukan dalam detail PO ini.");

                $expected = $detail->qty_ordered;
            } else {
                $expected = $inbound->expected_qty ?? ($inbound->work_order->qty_target ?? 0);
            }

            if ($expected <= 0)
                throw new \Exception("Gagal! Target Qty untuk referensi ini tidak ditemukan di sistem.");
            if ($totalInput != $expected)
                throw new \Exception("Gagal! Total Qty Lolos & Cacat ({$totalInput}) harus sama persis dengan Target Kedatangan ({$expected}).");

            $alreadyQc = QcInspection::where('inbound_delivery_id', $inbound->id)
                ->where('product_id', $request->product_id)
                ->where('purchase_order_id', $request->purchase_order_id)
                ->exists();
            if ($alreadyQc)
                throw new \Exception("Ditolak! Barang dari PO ini sudah melalui proses QC sebelumnya.");

            // ==========================================
            // LOGIKA BARU: FILTER & VALIDASI TALLY SHEET
            // ==========================================
            $tallies = [];
            $totalTallyCount = 0; // Variabel penyimpan total turus

            if ($request->has('defect_tallies')) {
                foreach ($request->defect_tallies as $kriteria => $jumlah) {
                    if ($jumlah > 0) {
                        $tallies[$kriteria] = (int) $jumlah;
                        $totalTallyCount += (int) $jumlah;
                    }
                }
            }

            // Validasi ketat jika ada barang reject
            if ($request->qty_reject > 0) {
                // Aturan 1: Tidak boleh kosong
                if (empty($tallies)) {
                    throw new \Exception("Gagal Simpan! Karena terdapat {$request->qty_reject} barang cacat, Anda wajib mengisi rincian di Tally Sheet.");
                }
                // Aturan 2: Total turus >= Jumlah fisik reject
                if ($totalTallyCount < $request->qty_reject) {
                    throw new \Exception("Gagal Simpan! Total rincian cacat di Tally Sheet ({$totalTallyCount}) tidak boleh kurang dari jumlah fisik barang yang ditolak ({$request->qty_reject}).");
                }
            }
            // ==========================================

            $produkData = \App\Models\Product::find($request->product_id);
            if ($produkData && empty($produkData->qr_token)) {
                $produkData->qr_token = 'FBR-' . Str::upper(Str::random(10)) . '-' . $produkData->id;
                $produkData->save();
            }

            if ($request->qty_pass > 0) {
                $errorKapasitas = $this->cekKapasitasRak($request->rak_id, $request->qty_pass);
                if ($errorKapasitas)
                    throw new \Exception($errorKapasitas);

                $this->updateStokRak($request->rak_id, $request->product_id, $request->qty_pass);
            }

            if ($request->qty_reject > 0) {
                $rakKarantina = \App\Models\Rak::where('tipe_rak', 'Karantina')->first();
                if (!$rakKarantina)
                    throw new \Exception('Rak Karantina belum dikonfigurasi di sistem!');

                $this->updateStokRak($rakKarantina->id, $request->product_id, $request->qty_reject);
            }

            $userId = auth()->id() ?? \App\Models\User::first()->id;

            $qcInspection = new QcInspection();
            $qcInspection->inbound_delivery_id = $inbound->id;
            $qcInspection->purchase_order_id = $request->purchase_order_id;
            $qcInspection->product_id = $request->product_id;
            $qcInspection->user_id = $userId;
            $qcInspection->qty_pass = $request->qty_pass;
            $qcInspection->qty_reject = $request->qty_reject;
            $qcInspection->notes = $request->notes;
            $qcInspection->defect_tallies = empty($tallies) ? null : json_encode($tallies);
            $qcInspection->save();

            $this->updateInboundStatus($inbound);

            DB::commit();
            return redirect()->route('inbound.show', $id)->with('success', 'Data QC Berhasil Disimpan & Stok Diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Fungsi pembantu untuk update status Inbound secara otomatis
     */
    private function updateInboundStatus($inbound)
    {
        if ($inbound->reference_type === 'Surat Jalan') {
            // Hitung total seluruh item dari seluruh PO yang ada di SJ ini
            $totalItems = 0;
            foreach ($inbound->surat_jalan->purchaseOrders as $po) {
                $totalItems += $po->details->count();
            }
        } else {
            $totalItems = 1;
        }

        $inspectedItems = QcInspection::where('inbound_delivery_id', $inbound->id)->count();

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
            QcInspection::create([
                'inbound_delivery_id' => $inbound->id,
                'qty_pass' => $request->qty_pass,
                'qty_reject' => $request->qty_reject,
                'notes' => $request->notes,
            ]);

            $inbound->update(['status' => 'Completed']);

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
            // PERBAIKAN: Jangan pakai increment() agar Observer terpanggil
            $stok->qty += $qty;
            $stok->save();
        } else {
            $rak->stok_rak()->create([
                'product_id' => $productId,
                'qty' => $qty
            ]); // create() sudah otomatis memanggil Observer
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
        $inbound = InboundDelivery::with([
            'surat_jalan.purchaseOrders.supplier',
            'work_order.product',
            'qc_inspections.product',
            'qc_inspections.user'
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
