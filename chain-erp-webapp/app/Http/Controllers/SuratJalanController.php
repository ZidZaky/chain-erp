<?php

namespace App\Http\Controllers;

use App\Models\SuratJalan;
use App\Models\SuratJalanDetail;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratJalanController extends Controller
{
    public function index()
    {
        $suratJalans = SuratJalan::with('details.purchaseOrder.supplier')->latest()->get();
        return view('surat_jalan.index', compact('suratJalans'));
    }

    public function show($id)
    {
        $suratJalan = SuratJalan::with(['details.purchaseOrder.supplier', 'details.material.unit'])->findOrFail($id);
        return view('surat_jalan.show', compact('suratJalan'));
    }

    public function create()
    {
        // 1. Tarik PO yang berstatus Approved, On Delivery, atau Selesai Parsial
        $availablePosRaw = PurchaseOrder::with(['supplier', 'details.material.unit'])
            ->whereIn('status', ['Approved', 'On Delivery', 'Selesai Parsial'])
            ->get();

        $availablePos = collect();

        // 2. Kalkulasi Sisa QTY & Filter PO yang sudah habis
        foreach ($availablePosRaw as $po) {
            $hasRemaining = false;

            foreach ($po->details as $det) {
                // Hitung berapa banyak material ini dari PO ini yang sudah dicatat di SuratJalanDetail
                $receivedSoFar = SuratJalanDetail::where('purchase_order_id', $po->id)
                    ->where('material_id', $det->material_id)
                    ->sum('qty_received');

                // Set sisa qty
                $det->sisa_qty = max(0, $det->qty_approved - $receivedSoFar);

                // Jika masih ada sisa, berarti PO ini layak ditampilkan di dropdown
                if ($det->sisa_qty > 0) {
                    $hasRemaining = true;
                }
            }

            // Jika masih ada item tersisa, masukkan ke daftar yang dikirim ke View
            if ($hasRemaining) {
                $availablePos->push($po);
            } else {
                // Safety: Jika ternyata sisa 0 tapi status belum 'Selesai Semua', update otomatis
                if ($po->status !== 'Selesai Semua') {
                    $po->update(['status' => 'Selesai Semua']);
                }
            }
        }

        return view('surat_jalan.create', compact('availablePos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'driver_name' => 'required|string',
            'license_plate' => 'required|string',
            'delivery_date' => 'required|date',
            'bukti_foto' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'items' => 'required|array'
        ], [
            'bukti_foto.mimes' => 'Format file bukti foto harus berupa JPEG, PNG, JPG, atau WEBP.',
            'bukti_foto.max' => 'Ukuran file bukti foto maksimal 5MB (5120 KB).',
        ]);

        DB::beginTransaction();
        try {
            // Proses Upload Bukti Foto jika ada
            $buktiFotoPath = null;
            if ($request->hasFile('bukti_foto')) {
                $file = $request->file('bukti_foto');
                $filename = 'bukti_sj_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $buktiFotoPath = Storage::disk('public')->putFileAs('surat_jalan', $file, $filename);
            }

            // Validasi sisa kuantitas untuk setiap material yang dikirim
            foreach ($request->items as $poId => $materials) {
                $po = PurchaseOrder::with('details.material')->findOrFail($poId);
                foreach ($materials as $matId => $qty) {
                    if ($qty > 0) {
                        $poDetail = $po->details->firstWhere('material_id', $matId);
                        if (!$poDetail) {
                            throw new \Exception("Material dengan ID {$matId} tidak ditemukan dalam PO {$po->po_number}.");
                        }

                        $receivedSoFar = SuratJalanDetail::where('purchase_order_id', $poId)
                            ->where('material_id', $matId)
                            ->sum('qty_received');

                        $sisaQty = $poDetail->qty_approved - $receivedSoFar;

                        if ($qty > $sisaQty) {
                            $matName = $poDetail->material->name ?? "Material ID {$matId}";
                            throw new \Exception("Jumlah diterima untuk {$matName} pada PO {$po->po_number} ({$qty}) melebihi sisa pesanan ({$sisaQty}).");
                        }
                    }
                }
            }

            // 1. Buat Dokumen Penerimaan
            $sj = SuratJalan::create([
                'sj_number' => 'DOC-RCV-' . date('Ymd') . '-' . rand(100, 999),
                'driver_name' => $request->driver_name,
                'license_plate' => $request->license_plate,
                'delivery_date' => $request->delivery_date,
                'status' => 'Received',
                'bukti_foto' => $buktiFotoPath,
            ]);

            $poIdsToUpdate = [];

            // 2. Simpan Detail Penerimaan dari inputan QTY User
            foreach ($request->items as $poId => $materials) {
                foreach ($materials as $matId => $qty) {
                    if ($qty > 0) {
                        SuratJalanDetail::create([
                            'surat_jalan_id' => $sj->id,
                            'purchase_order_id' => $poId,
                            'material_id' => $matId,
                            'qty_received' => $qty
                        ]);
                        $poIdsToUpdate[] = $poId;
                    }
                }
            }

            if (empty($poIdsToUpdate)) throw new \Exception("Harus ada minimal 1 barang yang diterima!");

            // 3. LOGIKA UPDATE STATUS PO OTOMATIS (Selesai Parsial / Selesai Semua)
            $poIdsToUpdate = array_unique($poIdsToUpdate);

            foreach ($poIdsToUpdate as $poId) {
                $po = PurchaseOrder::with('details')->find($poId);
                $isFullyReceived = true;

                foreach ($po->details as $poDetail) {
                    $totalReceived = SuratJalanDetail::where('purchase_order_id', $po->id)
                        ->where('material_id', $poDetail->material_id)
                        ->sum('qty_received');

                    // Jika total yang pernah diterima masih kurang dari target, berarti parsial
                    if ($totalReceived < $poDetail->qty_approved) {
                        $isFullyReceived = false;
                        break;
                    }
                }

                // Tentukan status akhir
                if ($isFullyReceived) {
                    $po->update(['status' => 'Selesai Semua']);
                } else {
                    $po->update(['status' => 'Selesai Parsial']);
                }
            }

            DB::commit();
            return redirect()->route('surat_jalan.index')->with('success', 'Dokumen Penerimaan berhasil dicatat dan barang siap masuk antrean QC!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function getPoBySupplier(Request $request)
    {
        $supplierId = $request->supplier_id;
        $pos = PurchaseOrder::where('supplier_id', $supplierId)
            ->whereIn('status', ['Approved', 'On Delivery', 'Selesai Parsial'])
            ->with('details.material.unit')
            ->get();
        return response()->json($pos);
    }
}
