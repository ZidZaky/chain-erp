<?php

namespace App\Http\Controllers;

use App\Models\QcInspection;
use App\Models\InboundDelivery;
use App\Models\Product;
use App\Models\Rak;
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

    /**
     * Show the form for creating a new resource.
     */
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
        $validated = $request->validate([
            'reference_number' => 'required|string|max:255|unique:inbound_deliveries,reference_number',
            'reference_type' => 'required|in:Purchase Order,Production Order',
            'product_id' => 'required|exists:products,id',
            'expected_qty' => 'required|integer|min:1',
            'received_date' => 'required|date',
        ], [
            'reference_number.unique' => 'Nomor Referensi ini sudah pernah diinput sebelumnya.',
        ]);
        InboundDelivery::create($validated);
        return redirect()->route('inbound.index')->with('success', 'Data Inbound berhasil dicatat dan menunggu proses QC.');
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
            // 1. Simpan history QC
            QcInspection::create([
                'inbound_delivery_id' => $inbound->id,
                'qty_pass' => $request->qty_pass,
                'qty_reject' => $request->qty_reject,
                'notes' => $request->notes,
            ]);

            // 2. Ubah status Inbound
            $inbound->update(['status' => 'Completed']);

            // 3. Tambahkan stok ke rak jika ada barang lolos
            if ($request->qty_pass > 0) {
                $this->updateStokRak($request->rak_id, $inbound->product_id, $request->qty_pass);
            }

            DB::commit();
            return redirect()->route('inbound.index')->with('success', 'QC Selesai! Barang yang lolos berhasil disimpan ke Rak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['Terjadi kesalahan sistem database: ' . $e->getMessage()]);
        }
    }

    /**
     * Menambah qty barang ke dalam tabel pivot rak dan mengubah status rak jika penuh
     */
    private function updateStokRak($rakId, $productId, $qtyPass)
    {
        $rak = Rak::findOrFail($rakId);
        $stokTersedia = $rak->products()->where('product_id', $productId)->first();

        // Tambah qty jika barang sudah ada di rak tersebut, atau insert baru jika belum ada
        if ($stokTersedia) {
            $stokBaru = $stokTersedia->pivot->qty + $qtyPass;
            $rak->products()->updateExistingPivot($productId, ['qty' => $stokBaru]);
        } else {
            $rak->products()->attach($productId, ['qty' => $qtyPass]);
        }

        // Hitung ulang total isi rak SETELAH barang baru masuk
        $totalTerbaru = DB::table('stok_rak')->where('rak_id', $rak->id)->sum('qty');

        // Ubah status jika kapasitas sudah menyentuh batas maksimal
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
