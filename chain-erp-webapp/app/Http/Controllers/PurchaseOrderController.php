<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseOrderController extends Controller
{
    // FR24: Lihat Daftar PO
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with(['supplier', 'userRequest'])->latest()->get();
        return view('po.index', compact('purchaseOrders'));
    }

    // FR23: Menampilkan Form Buat Draft PO
    public function create(Request $request)
    {
        $suppliers = Supplier::all();
        $materials = Product::where('type', 'Raw Material')->with('unit')->get();

        // LOGIKA BARU: Tangkap data otomatis dari hasil kalkulasi MRP
        $autoMaterials = [];
        if ($request->has('mrp_mats') && $request->has('mrp_qtys')) {
            $matIds = explode(',', $request->mrp_mats);
            $qtys = explode(',', $request->mrp_qtys);

            foreach ($matIds as $index => $id) {
                // Cari detail materialnya
                $mat = Product::with('unit')->find($id);
                if ($mat) {
                    $autoMaterials[] = [
                        'id' => $mat->id,
                        'sku' => $mat->sku,
                        'name' => $mat->name,
                        'unit_symbol' => $mat->unit->symbol ?? '-',
                        'purchase_price' => $mat->purchase_price,
                        'qty_needed' => $qtys[$index] // Kuantitas yang kurang (Shortage)
                    ];
                }
            }
        }

        return view('po.create', compact('suppliers', 'materials', 'autoMaterials'));
    }

    // FR23: Simpan Draft PO
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'material_id' => 'required|array|min:1',
            'qty_ordered' => 'required|array|min:1',
            'price_per_unit' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;

            // 1. Buat Header PO
            $po = PurchaseOrder::create([
                'po_number' => 'PO-' . date('Ymd') . '-' . rand(100, 999),
                'supplier_id' => $request->supplier_id,
                'order_date' => $request->order_date,
                'expected_delivery_date' => $request->expected_delivery_date,
                'status' => 'Submitted', // Langsung Submitted untuk di-review Manager
                'user_request_id' => Auth::id(), // FR: Mencatat siapa yg request
                'notes' => $request->notes,
                'total_amount' => 0 // Sementara 0, dihitung di bawah
            ]);

            // 2. Simpan Detail & Hitung Total
            foreach ($request->material_id as $key => $materialId) {
                $qty = $request->qty_ordered[$key];
                $price = $request->price_per_unit[$key];
                $subTotal = $qty * $price;

                $totalAmount += $subTotal;

                PurchaseOrderDetail::create([
                    'purchase_order_id' => $po->id,
                    'material_id' => $materialId,
                    'qty_ordered' => $qty,
                    'price_per_unit' => $price,
                    'total_price' => $subTotal,
                ]);
            }

            // 3. Update Total Amount di Header
            $po->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('po.index')->with('success', 'Purchase Order berhasil dibuat dan menunggu Approval!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Menampilkan Detail PO
    public function show($id)
    {
        $po = PurchaseOrder::with(['supplier', 'details.material.unit', 'userRequest', 'userApproved'])->findOrFail($id);
        return view('po.show', compact('po'));
    }

    // ==========================================
    // FR25: APPROVAL PO (Hanya untuk Manager)
    // ==========================================
    public function approve(Request $request, $id)
    {
        $po = PurchaseOrder::findOrFail($id);

        // Validasi Role di Controller (Selain middleware)
        if (Auth::user()->role != 'Manager' && Auth::user()->role != 'Admin') {
            return back()->with('error', 'Anda tidak memiliki hak akses untuk Approve PO.');
        }

        $status = $request->input('action') == 'approve' ? 'Approved' : 'Rejected';

        $po->update([
            'status' => $status,
            'user_approved_id' => Auth::id()
        ]);

        return back()->with('success', 'Status PO berhasil diubah menjadi: ' . $status);
    }

    // ==========================================
    // FR27: UPDATE STATUS PO SELESAI
    // ==========================================
    public function markCompleted($id)
    {
        $po = PurchaseOrder::findOrFail($id);
        $po->update(['status' => 'Selesai']);

        return back()->with('success', 'PO telah ditandai Selesai.');
    }

    // ==========================================
    // FR26: CETAK/EXPORT PO (PDF / Print View)
    // ==========================================
    public function print($id)
    {
        $po = PurchaseOrder::with(['supplier', 'details.material.unit', 'userApproved'])->findOrFail($id);

        $template = \App\Models\DocumentTemplate::where('document_code', 'PO')->first();

        return view('po.print', compact('po', 'template'));
    }
}
