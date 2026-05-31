<?php

namespace App\Http\Controllers;

use App\Models\SuratJalan;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratJalanController extends Controller
{
    public function index()
    {
        // Load Surat Jalan beserta PO dan Supplier dari masing-masing PO
        $suratJalans = SuratJalan::with('purchaseOrders.supplier')->latest()->get();
        return view('surat_jalan.index', compact('suratJalans'));
    }

    public function create()
    {
        // Cukup cek status 'Approved'.
        // Hapus "whereNull('surat_jalan_id')" karena kolomnya sudah tidak ada.
        $availablePos = PurchaseOrder::with(['supplier', 'details.material.unit'])
            ->where('status', 'Approved')
            ->get();

        return view('surat_jalan.create', compact('availablePos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'driver_name' => 'required|string',
            'license_plate' => 'required|string',
            'delivery_date' => 'required|date',
            'po_ids' => 'required|array|min:1'
        ], [
            'driver_name.required' => 'Nama pengemudi wajib diisi.',
            'license_plate.required' => 'Plat nomor kendaraan wajib diisi.',
            'delivery_date.required' => 'Tanggal pengiriman wajib diisi.',
            'delivery_date.date' => 'Format tanggal tidak valid.',
            'po_ids.required' => 'Minimal pilih 1 Purchase Order.',
            'po_ids.array' => 'Data Purchase Order tidak valid.',
            'po_ids.min' => 'Minimal pilih 1 Purchase Order.'
        ]);

        DB::beginTransaction();
        try {
            $sj = SuratJalan::create([
                'sj_number' => 'SJ-' . date('Ymd') . '-' . rand(100, 999),
                'driver_name' => $request->driver_name,
                'license_plate' => $request->license_plate,
                'delivery_date' => $request->delivery_date,
                'status' => 'On Delivery',
            ]);

            // 1. Masukkan data ke Tabel Pivot (Attach)
            $sj->purchaseOrders()->attach($request->po_ids);

            // 2. Ubah status PO menjadi On Delivery
            PurchaseOrder::whereIn('id', $request->po_ids)->update([
                'status' => 'On Delivery'
            ]);

            DB::commit();
            return redirect()->route('surat_jalan.index')->with('success', 'Surat Jalan berhasil dibuat! Truk berangkat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // FUNGSI SELESAIKAN SURAT JALAN
    public function complete($id)
    {
        DB::beginTransaction();
        try {
            $sj = SuratJalan::findOrFail($id);
            $sj->update(['status' => 'Received']);

            $poIds = $sj->purchaseOrders->pluck('id');
            PurchaseOrder::whereIn('id', $poIds)->update([
                'status' => 'Selesai'
            ]);

            DB::commit();
            return back()->with('success', 'Surat Jalan selesai. Barang telah diterima.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // FUNGSI BATALKAN SURAT JALAN
    public function cancel($id)
    {
        DB::beginTransaction();
        try {
            $sj = SuratJalan::findOrFail($id);

            // 1. Ubah status Surat Jalan jadi Dibatalkan
            $sj->update(['status' => 'Dibatalkan']);

            // 2. Kembalikan status PO menjadi 'Approved' agar masuk lagi ke halaman Create.
            // KITA TIDAK MENGHAPUS (DETACH) RELASI, sehingga PO tetap tercatat di modal detail SJ ini!
            $poIds = $sj->purchaseOrders->pluck('id'); // Ambil semua ID PO di dalam SJ ini
            PurchaseOrder::whereIn('id', $poIds)->update([
                'status' => 'Approved'
            ]);

            DB::commit();
            return back()->with('success', 'Surat Jalan dibatalkan. PO dikembalikan ke daftar siap angkut.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}
