<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Rak;
use App\Models\StokRak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with(['creator', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('stock_opname.index', compact('opnames'));
    }

    public function create()
    {
        $raks = Rak::orderBy('nama_rak', 'asc')->get();
        return view('stock_opname.create', compact('raks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opname_date' => 'required|date',
            'rak_id' => 'nullable|exists:rak,id',
        ]);

        DB::beginTransaction();
        try {
            $today = now()->format('Ymd');
            $lastSO = StockOpname::whereDate('created_at', now()->today())->lockForUpdate()->orderBy('id', 'desc')->first();
            $urut = $lastSO ? ((int) substr($lastSO->document_number, -3)) + 1 : 1;
            $documentNumber = 'SO-' . $today . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

            $so = StockOpname::create([
                'document_number' => $documentNumber,
                'opname_date' => $request->opname_date,
                'status' => 'Draft',
                'created_by' => auth()->id() ?? 1,
                'notes' => $request->notes,
            ]);

            $query = StokRak::with('product')->where('qty', '>', 0);

            if ($request->filled('rak_id')) {
                $query->where('rak_id', $request->rak_id);
            }

            $stokAktual = $query->get();

            if ($stokAktual->isEmpty()) {
                throw new \Exception("Inventory Kosong! Tidak ada barang yang bisa di-opname pada lokasi ini.");
            }

            foreach ($stokAktual as $stok) {
                StockOpnameDetail::create([
                    'stock_opname_id' => $so->id,
                    'rak_id' => $stok->rak_id,
                    'product_id' => $stok->product_id,
                    'system_qty' => $stok->qty,
                ]);
            }

            $so->update(['status' => 'Counting']);

            DB::commit();
            return redirect()->route('stock_opname.show', $so->id)->with('success', 'Dokumen SO berhasil dibuat! Silakan mulai perhitungan fisik.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat SO: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $so = StockOpname::with(['details.product', 'details.rak'])->findOrFail($id);

        if (in_array($so->status, ['Need Approval', 'Completed', 'Rejected'])) {
            return view('stock_opname.reconciliation', compact('so'));
        }

        return view('stock_opname.counting', compact('so'));
    }

    public function storeCount(Request $request, $id)
    {
        $request->validate([
            'physical_qty' => 'required|array',
            'physical_qty.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $so = StockOpname::findOrFail($id);

            if ($so->status !== 'Counting') {
                throw new \Exception("Dokumen ini tidak dalam status proses perhitungan.");
            }

            foreach ($request->physical_qty as $detailId => $qtyFisik) {
                $detail = StockOpnameDetail::findOrFail($detailId);

                $variance = $qtyFisik - $detail->system_qty;

                $detail->update([
                    'physical_qty' => $qtyFisik,
                    'variance' => $variance,
                    'notes' => $request->notes[$detailId] ?? null,
                ]);
            }

            $so->update(['status' => 'Need Approval']);

            DB::commit();
            return redirect()->route('stock_opname.show', $so->id)->with('success', 'Perhitungan fisik selesai! Menunggu approval dari Manager.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function approve($id)
    {

        DB::beginTransaction();
        try {
            $so = StockOpname::with('details')->findOrFail($id);

            if ($so->status !== 'Need Approval') {
                throw new \Exception("Hanya dokumen berstatus 'Need Approval' yang bisa di-ACC.");
            }

            foreach ($so->details as $detail) {
                if ($detail->variance != 0) {
                    $stokRak = StokRak::where('rak_id', $detail->rak_id)
                        ->where('product_id', $detail->product_id)
                        ->first();

                    if ($stokRak) {
                        $stokRak->update(['qty' => $detail->physical_qty]);
                    } else {
                        if ($detail->physical_qty > 0) {
                            StokRak::create([
                                'rak_id' => $detail->rak_id,
                                'product_id' => $detail->product_id,
                                'qty' => $detail->physical_qty
                            ]);
                        }
                    }
                }
            }

            $so->update([
                'status' => 'Completed',
                'approved_by' => auth()->id() ?? 1
            ]);

            DB::commit();
            $redirectRoute = auth()->user()->role === 'Manager' ? 'approval.index' : 'stock_opname.index';
            return redirect()->route($redirectRoute)->with('success', 'Stock Opname telah di-Approve. Stok di sistem berhasil diperbarui secara otomatis!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses Approval: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_notes' => 'required|string|max:500'
        ]);

        DB::beginTransaction();
        try {
            $so = StockOpname::findOrFail($id);

            if ($so->status !== 'Need Approval') {
                throw new \Exception("Hanya dokumen berstatus 'Need Approval' yang bisa ditolak.");
            }

            $so->update([
                'status' => 'Rejected',
                'rejection_notes' => $request->rejection_notes,
                'approved_by' => auth()->id() ?? 1
            ]);

            DB::commit();
            $redirectRoute = auth()->user()->role === 'Manager' ? 'approval.index' : 'stock_opname.index';
            return redirect()->route($redirectRoute)->with('success', 'Dokumen Stock Opname berhasil DITOLAK dan dikembalikan ke staf gudang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses penolakan: ' . $e->getMessage());
        }
    }
    public function downloadPdf($id)
    {
        $so = StockOpname::with(['details.product', 'details.rak', 'creator', 'approver'])->findOrFail($id);

        return view('stock_opname.print_report', compact('so'));
    }
}
