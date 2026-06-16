<?php

namespace App\Http\Controllers;

use App\Models\SuratJalan;
use App\Models\SuratJalanDetail;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratJalanController extends Controller
{
    public function index()
    {
        $suratJalans = SuratJalan::with('details.purchaseOrder.supplier')->latest()->get();
        return view('surat_jalan.index', compact('suratJalans'));
    }

    public function create()
    {
        // 1. Tarik PO yang berstatus SELESAI atau SELESAI PARSIAL (Belum Selesai Semua)
        $availablePosRaw = PurchaseOrder::with(['supplier', 'details.material.unit'])
            ->whereIn('status', ['Selesai', 'Selesai Parsial'])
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
                $det->sisa_qty = $det->qty_approved - $receivedSoFar;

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
            'items' => 'required|array'
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat Dokumen Penerimaan
            $sj = SuratJalan::create([
                'sj_number' => 'DOC-RCV-' . date('Ymd') . '-' . rand(100, 999),
                'driver_name' => $request->driver_name,
                'license_plate' => $request->license_plate,
                'delivery_date' => $request->delivery_date,
                'status' => 'Received',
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
}
