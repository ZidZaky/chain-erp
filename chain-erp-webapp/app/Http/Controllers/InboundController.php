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
    public function index()
    {
        // PERBAIKAN: Ganti 'purchaseOrders' menjadi 'details.purchaseOrder.supplier'
        $inboundsSupplier = InboundDelivery::with(['surat_jalan.details.purchaseOrder.supplier'])
            ->where('reference_type', 'Surat Jalan')
            ->orderBy('created_at', 'desc')
            ->get();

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
                // PERBAIKAN: Tarik relasi dari 'details'
                $data = SuratJalan::with('details.purchaseOrder')
                    ->whereNotIn('sj_number', $existingInbounds)
                    ->get();
            } else {
                $data = \App\Models\WorkOrder::with('product')
                    ->where('status', 'Completed')
                    ->whereNotIn('wo_number', $existingInbounds)
                    ->get();
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function create()
    {
        $products = Product::all();
        return view('inbound.create', compact('products'));
    }

    public function store(Request $request)
    {
        $type = $request->reference_type;
        $sourceId = $request->source_id;

        if ($type === 'Surat Jalan') {
            $source = SuratJalan::findOrFail($sourceId);
            $refNumber = $source->sj_number;
            $sjId = $source->id;
            $woId = null;
            $productId = null;
            $expectedQty = null;
        } else {
            $source = \App\Models\WorkOrder::findOrFail($sourceId);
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
            'surat_jalan_id' => $sjId,
            'work_order_id' => $woId,
            'reference_number' => $refNumber,
            'reference_type' => $type,
            'product_id' => $productId,
            'expected_qty' => $expectedQty,
            'received_date' => $request->received_date ?? now(),
            'status' => 'Pending QC',
        ]);

        return redirect()->route('inbound.index')->with('success', 'Manifest Dokumen Penerimaan berhasil diterima. Silakan lanjut ke proses QC.');
    }

    public function show(string $id)
    {
        $inbound = InboundDelivery::with([
            'surat_jalan.details.purchaseOrder.supplier',
            'surat_jalan.details.material',
            'work_order.product',
            'qc_inspections.user'
        ])->findOrFail($id);

        $raks = Rak::where('tipe_rak', 'Reguler')
            ->where('status', '!=', 'Penuh')
            ->get();

        return view('inbound.show', compact('inbound', 'raks'));
    }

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
            $inbound = InboundDelivery::with(['surat_jalan.details', 'work_order'])->findOrFail($id);
            $totalInput = $request->qty_pass + $request->qty_reject;

            if ($request->qty_reject > 0 && empty(trim($request->notes))) {
                throw new \Exception("MAAF, INPUT BARANG CACAT WAJIB ADA NOTE! Anda harus mengisi Catatan QC untuk menjelaskan alasan penolakan.");
            }

            if ($inbound->reference_type === 'Surat Jalan') {
                $sjDetail = \App\Models\SuratJalanDetail::where('surat_jalan_id', $inbound->surat_jalan_id)
                    ->where('purchase_order_id', $request->purchase_order_id)
                    ->where('material_id', $request->product_id)
                    ->first();

                if (!$sjDetail)
                    throw new \Exception("Sistem Error: Produk tidak ditemukan dalam Dokumen Penerimaan ini.");

                $expected = $sjDetail->qty_received;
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

            $tallies = [];
            $totalTallyCount = 0;

            if ($request->has('defect_tallies')) {
                foreach ($request->defect_tallies as $kriteria => $jumlah) {
                    if ($jumlah > 0) {
                        $tallies[$kriteria] = (int) $jumlah;
                        $totalTallyCount += (int) $jumlah;
                    }
                }
            }

            if ($request->qty_reject > 0) {
                if (empty($tallies)) {
                    throw new \Exception("Gagal Simpan! Karena terdapat {$request->qty_reject} barang cacat, Anda wajib mengisi rincian di Tally Sheet.");
                }
                if ($totalTallyCount < $request->qty_reject) {
                    throw new \Exception("Gagal Simpan! Total rincian cacat di Tally Sheet ({$totalTallyCount}) tidak boleh kurang dari jumlah fisik barang yang ditolak ({$request->qty_reject}).");
                }
            }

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

    private function updateInboundStatus($inbound)
    {
        if ($inbound->reference_type === 'Surat Jalan') {
            $totalItems = \App\Models\SuratJalanDetail::where('surat_jalan_id', $inbound->surat_jalan_id)->count();
        } else {
            $totalItems = 1;
        }

        $inspectedItems = QcInspection::where('inbound_delivery_id', $inbound->id)->count();

        if ($inspectedItems >= $totalItems) {
            $inbound->update(['status' => 'Completed']);
        }
    }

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
        // PERBAIKAN: Ganti 'purchase_order' menjadi 'surat_jalan.details.purchaseOrder.supplier'
        $inbound = InboundDelivery::with([
            'surat_jalan.details.purchaseOrder.supplier',
            'work_order.product',
            'qc_inspections.product',
            'qc_inspections.user'
        ])->findOrFail($id);

        return view('inbound.report_print', compact('inbound'));
    }
}
