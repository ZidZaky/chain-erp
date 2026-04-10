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
    { {
            $inbounds = InboundDelivery::with('product')->orderBy('created_at', 'desc')->get();
            return view('inbound.index', compact('inbounds'));
        }
    }

    public function getReferenceData(Request $request)
    {
        $type = $request->type;

        try {
            // Ambil semua nomor referensi yang sudah ada di tabel inbound agar tidak diduplikasi
            $existingInbounds = InboundDelivery::pluck('reference_number')->toArray();

            if ($type === 'Purchase Order') {
                // Ambil PO yang Approved dan BELUM PERNAH di-inbound
                $data = PurchaseOrder::with('details.material')
                    ->where('status', 'Approved')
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

        // 1. Ambil data Sumber
        if ($type === 'Purchase Order') {
            $source = PurchaseOrder::with('details')->findOrFail($sourceId);
            $refNumber = $source->po_number;
        } else {
            $source = WorkOrder::findOrFail($sourceId);
            $refNumber = $source->wo_number;
        }

        // 2. PROTEKSI SISI SERVER: Jika user mencoba bypass dropdown
        $exists = InboundDelivery::where('reference_number', $refNumber)->exists();
        if ($exists) {
            return back()->with('error', 'Nomor dokumen ini sudah pernah dikonfirmasi kedatangannya!');
        }

        // 3. Siapkan Data
        if ($type === 'Purchase Order') {
            $detail = $source->details->first();
            $data = [
                'purchase_order_id' => $source->id,
                'reference_number' => $source->po_number,
                'product_id' => $detail->material_id,
                'expected_qty' => $detail->qty_ordered,
                'reference_type' => 'Purchase Order',
            ];
        } else {
            $data = [
                'work_order_id' => $source->id,
                'reference_number' => $source->wo_number,
                'product_id' => $source->product_id,
                'expected_qty' => $source->qty_target,
                'reference_type' => 'Production Order',
            ];
        }

        $data['received_date'] = $request->received_date ?? now();
        $data['status'] = 'Pending QC';

        InboundDelivery::create($data);

        return redirect()->route('inbound.index')->with('success', 'Penerimaan berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inbound = InboundDelivery::with('product', 'qc_inspection')->findOrFail($id);
        $raks = Rak::where('status', 'Tersedia')->get();
        return view('inbound.show', compact('inbound', 'raks'));
    }

    //akeh banget woy cek clean code, validation, error handling, transaksi database dll
    /**
     * FUNGSI UTAMA: Menangani alur request QC
     */
    public function processQc(Request $request, $id)
    {
        $inbound = InboundDelivery::findOrFail($id);

        $request->validate([
            'qty_pass' => 'required|integer|min:0',
            'qty_reject' => 'required|integer|min:0',
            'notes' => 'nullable|string',
            'rak_id' => 'required_if:qty_pass,>,0'
        ], [
            'rak_id.required_if' => 'Anda wajib memilih Lokasi Rak untuk menyimpan barang yang lolos QC.'
        ]);

        $errorJumlah = $this->cekKesesuaianJumlahQc($request->qty_pass, $request->qty_reject, $inbound->expected_qty);
        if ($errorJumlah) {
            return back()->withErrors([$errorJumlah])->withInput();
        }

        if ($request->qty_pass > 0) {
            $errorKapasitas = $this->cekKapasitasRak($request->rak_id, $request->qty_pass);
            if ($errorKapasitas) {
                return back()->withErrors([$errorKapasitas])->withInput();
            }
        }

        return $this->eksekusiTransaksiQc($inbound, $request);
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
    private function updateStokRak($rakId, $productId, $qtyPass)
    {
        $rak = Rak::findOrFail($rakId);

        // Cari apakah produk sudah ada di rak tersebut
        $stokTersedia = $rak->products()->where('product_id', $productId)->first();

        if ($stokTersedia) {
            $stokBaru = $stokTersedia->pivot->qty + $qtyPass;
            $rak->products()->updateExistingPivot($productId, ['qty' => $stokBaru]);
        } else {
            $rak->products()->attach($productId, ['qty' => $qtyPass]);
        }

        // cek status penuh rak
        $totalTerbaru = DB::table('stok_rak')->where('rak_id', $rak->id)->sum('qty');
        if ($totalTerbaru >= $rak->kapasitas) {
            $rak->update(['status' => 'Penuh']);
        }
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
