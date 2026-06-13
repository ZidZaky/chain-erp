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
        // 1. UBAH BAGIAN INI: Load supplier beserta produk-produknya
        $suppliers = Supplier::with(['products' => function ($query) {
            $query->where('type', 'Raw Material')->with('unit');
        }])->get();

        // (Opsional) Tetap ambil semua material untuk fallback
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
            'expected_delivery_date' => 'nullable|date|after:order_date',
            'payment_status' => 'required|in:Hutang,Lunas,Beli', // <-- Tambahkan validasi ini
            'material_id' => 'required|array',
            'material_id.*' => 'required|exists:products,id|distinct',
            'qty_ordered' => 'required|array',
            'qty_ordered.*' => 'required|numeric|min:0.01',
            'price_per_unit' => 'required|array',
            'price_per_unit.*' => 'required|numeric|min:0',
            'order_date' => 'required|date|after_or_equal:today',
            'expected_delivery_date' => 'nullable|date|after_or_equal:order_date',
        ], [
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier tidak ditemukan di sistem.',
            'order_date.required' => 'Tanggal pesanan wajib diisi.',
            'order_date.date' => 'Format tanggal pesanan tidak valid.',
            'expected_delivery_date.date' => 'Format tanggal estimasi tidak valid.',
            'expected_delivery_date.after' => 'Tanggal estimasi kedatangan harus setelah tanggal pesanan.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
            'material_id.required' => 'Material wajib dipilih.',
            'material_id.*.exists' => 'Material tidak ditemukan di sistem.',
            'material_id.*.distinct' => 'Terdapat duplikasi pada material yang dipilih. Silakan hapus baris yang ganda.',
            'qty_ordered.required' => 'Kuantitas pesanan wajib diisi.',
            'qty_ordered.*.required' => 'Kuantitas pesanan wajib diisi.',
            'qty_ordered.*.numeric' => 'Kuantitas pesanan harus berupa angka.',
            'qty_ordered.*.min' => 'Kuantitas pesanan tidak boleh nol atau negatif.',
            'price_per_unit.required' => 'Harga per unit wajib diisi.',
            'price_per_unit.*.required' => 'Harga per unit wajib diisi.',
            'price_per_unit.*.numeric' => 'Harga per unit harus berupa angka.',
            'price_per_unit.*.min' => 'Harga tidak boleh negatif.',
            'order_date.after_or_equal' => 'Tanggal pesanan tidak boleh mundur (backdate).',
            'expected_delivery_date.after_or_equal' => 'Estimasi kedatangan minimal harus sama dengan tanggal order.',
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
                'payment_status' => $request->payment_status, // <-- Tangkap inputan form
                'status' => 'Submitted',
                'user_request_id' => Auth::id(),
                'notes' => $request->notes,
                'total_amount' => 0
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

    // ==========================================
    // DSS: SMART PROCUREMENT GENERATOR
    // ==========================================
    public function smartCreate(Request $request)
    {
        if (!$request->has('mrp_mats') || !$request->has('mrp_qtys')) {
            return redirect()->route('po.index')->with('error', 'Data MRP tidak valid.');
        }

        $matIds = explode(',', $request->mrp_mats);
        $qtys = explode(',', $request->mrp_qtys);

        $shortages = [];
        foreach ($matIds as $idx => $id) {
            $shortages[$id] = $qtys[$idx] ?? 0;
        }

        // Ambil data material beserta relasi supplier-nya
        $materials = Product::with(['unit', 'suppliers'])->whereIn('id', $matIds)->get();

        // 1. ALGORITMA PERHITUNGAN PRIORITAS SUPPLIER
        $supplierScores = [];
        foreach ($materials as $mat) {
            foreach ($mat->suppliers as $sup) {
                if (!isset($supplierScores[$sup->id])) {
                    $supplierScores[$sup->id] = ['supplier' => $sup, 'count' => 0, 'materials' => []];
                }
                // Hitung berapa banyak material shortage yang bisa disuplai oleh supplier ini
                $supplierScores[$sup->id]['count']++;
                $supplierScores[$sup->id]['materials'][] = $mat->id;
            }
        }

        // Urutkan supplier dari yang cakupannya paling banyak (Descending)
        usort($supplierScores, function ($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        // 2. MAPPING MATERIAL KE SUPPLIER TERBAIK
        $assignedMaterials = [];
        $suggestedPOs = [];

        foreach ($supplierScores as $supData) {
            $poItems = [];
            foreach ($supData['materials'] as $matId) {
                if (!in_array($matId, $assignedMaterials)) {
                    $mat = $materials->firstWhere('id', $matId);
                    $poItems[] = [
                        'material' => $mat,
                        'qty_needed' => $shortages[$matId]
                    ];
                    $assignedMaterials[] = $matId; // Tandai sudah ada suppliernya
                }
            }
            if (count($poItems) > 0) {
                $suggestedPOs[] = [
                    'supplier' => $supData['supplier'],
                    'items' => $poItems
                ];
            }
        }

        // 3. IDENTIFIKASI MATERIAL TANPA SUPPLIER (Unassigned)
        $unassigned = [];
        foreach ($materials as $mat) {
            if (!in_array($mat->id, $assignedMaterials)) {
                $unassigned[] = [
                    'material' => $mat,
                    'qty_needed' => $shortages[$mat->id]
                ];
            }
        }

        $allSuppliers = Supplier::all(); // Untuk dropdown pilihan manual

        return view('po.smart_create', compact('suggestedPOs', 'unassigned', 'allSuppliers'));
    }

    public function smartStore(Request $request)
    {
        $request->validate([
            'po.*.expected_delivery_date' => 'nullable|date|after:order_date',
            'po.*.items.*.qty' => 'sometimes|required|numeric|min:0.01',
            'po.*.items.*.price' => 'sometimes|required|numeric|min:0',
            'unassigned.*.qty' => 'sometimes|required|numeric|min:0.01',
            'unassigned.*.price' => 'sometimes|required|numeric|min:0',
            'unassigned.*.supplier_id' => 'nullable|exists:suppliers,id',
            'order_date' => 'required|date|after_or_equal:today',
            'expected_delivery_date' => 'nullable|date|after_or_equal:order_date',
        ], [
            'order_date.required' => 'Tanggal pesanan wajib diisi.',
            'order_date.date' => 'Format tanggal pesanan tidak valid.',
            'po.*.expected_delivery_date.date' => 'Format tanggal estimasi tidak valid.',
            'po.*.expected_delivery_date.after' => 'Tanggal estimasi kedatangan harus setelah tanggal pesanan.',
            'po.*.items.*.qty.required' => 'Kuantitas item wajib diisi.',
            'po.*.items.*.qty.numeric' => 'Kuantitas item harus berupa angka.',
            'po.*.items.*.qty.min' => 'Kuantitas item yang disarankan tidak boleh nol atau negatif.',
            'po.*.items.*.price.required' => 'Harga item wajib diisi.',
            'po.*.items.*.price.numeric' => 'Harga item harus berupa angka.',
            'po.*.items.*.price.min' => 'Harga item yang disarankan tidak boleh negatif.',
            'unassigned.*.qty.required' => 'Kuantitas item manual wajib diisi.',
            'unassigned.*.qty.numeric' => 'Kuantitas item manual harus berupa angka.',
            'unassigned.*.qty.min' => 'Kuantitas item manual tidak boleh nol atau negatif.',
            'unassigned.*.price.required' => 'Harga item manual wajib diisi.',
            'unassigned.*.price.numeric' => 'Harga item manual harus berupa angka.',
            'unassigned.*.price.min' => 'Harga item manual tidak boleh negatif.',
            'unassigned.*.supplier_id.exists' => 'Supplier yang dipilih tidak ditemukan.',
            'order_date.after_or_equal' => 'Tanggal pesanan tidak boleh mundur (backdate).',
            'expected_delivery_date.after_or_equal' => 'Estimasi kedatangan minimal harus sama dengan tanggal order.',
        ]);

        DB::beginTransaction();
        try {
            $finalPOs = []; // Array penampung per supplier_id

            // 1. Ekstrak data dari Grup Rekomendasi
            if ($request->has('po')) {
                foreach ($request->po as $supId => $data) {
                    if (!isset($data['items'])) continue;
                    foreach ($data['items'] as $matId => $item) {
                        // Cek apakah di-ceklis (dipilih)
                        if (isset($item['selected']) && $item['selected'] == 1) {
                            $finalPOs[$supId][$matId] = [
                                'qty' => $item['qty'],
                                'price' => $item['price']
                            ];
                        }
                    }
                }
            }

            // 2. Ekstrak data dari Material Manual (Unassigned)
            if ($request->has('unassigned')) {
                foreach ($request->unassigned as $matId => $item) {
                    if (!empty($item['supplier_id'])) { // Jika supplier dipilih
                        $supId = $item['supplier_id'];
                        $finalPOs[$supId][$matId] = [
                            'qty' => $item['qty'],
                            'price' => $item['price']
                        ];
                    }
                }
            }

            if (empty($finalPOs)) {
                return back()->with('error', 'Tidak ada item yang dipilih untuk dibuatkan PO.');
            }

            // 3. GENERATE BANYAK PO SEKALIGUS
            $createdCount = 0;
            foreach ($finalPOs as $supplierId => $items) {
                $totalAmount = 0;

                // TANGKAP DATA ESTIMASI TIBA, CATATAN, & PEMBAYARAN DARI FORM (Jika Ada)
                $expectedDate = $request->input("po.{$supplierId}.expected_delivery_date");
                $notes = $request->input("po.{$supplierId}.notes");
                // Ambil payment_status, jika tidak ada (karena dari Unassigned), set default 'Hutang'
                $paymentStatus = $request->input("po.{$supplierId}.payment_status", 'Hutang');

                $po = PurchaseOrder::create([
                    'po_number' => 'PO-' . date('Ymd') . '-' . rand(100, 999) . $createdCount,
                    'supplier_id' => $supplierId,
                    'order_date' => $request->order_date,
                    'expected_delivery_date' => $expectedDate,
                    'payment_status' => $paymentStatus,        // <-- Masukkan data pembayaran di sini
                    'notes' => $notes,
                    'status' => 'Submitted',
                    'user_request_id' => Auth::id(),
                    'total_amount' => 0
                ]);

                foreach ($items as $matId => $details) {
                    $qty = $details['qty'];
                    $price = $details['price'];
                    $subTotal = $qty * $price;
                    $totalAmount += $subTotal;

                    PurchaseOrderDetail::create([
                        'purchase_order_id' => $po->id,
                        'material_id' => $matId,
                        'qty_ordered' => $qty,
                        'price_per_unit' => $price,
                        'total_price' => $subTotal,
                    ]);
                }

                $po->update(['total_amount' => $totalAmount]);
                $createdCount++;
            }

            DB::commit();
            return redirect()->route('po.index')->with('success', "Smart Procurement Sukses! $createdCount Draft PO berhasil digenerate.");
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
        $po = PurchaseOrder::with('details')->findOrFail($id);

        if (Auth::user()->role != 'Manager' && Auth::user()->role != 'Admin') {
            return back()->with('error', 'Anda tidak memiliki hak akses.');
        }

        $action = $request->input('action');

        // VALIDASI BERDASARKAN AKSI
        if ($action == 'reject' || $action == 'revise') {
            $request->validate(['revision_note' => 'required|string|min:10'], [
                'revision_note.required' => 'Catatan revisi/penolakan wajib diisi.',
                'revision_note.string' => 'Catatan revisi/penolakan harus berupa teks.',
                'revision_note.min' => 'Catatan harus berisi minimal 10 karakter.',
            ]);
        }

        if ($action == 'revise') {
            $request->validate([
                'qty_approved' => 'required|array',
                'qty_approved.*' => 'required|numeric|min:0.01',
            ], [
                'qty_approved.required' => 'Kuantitas yang disetujui wajib diisi.',
                'qty_approved.array' => 'Format data kuantitas tidak valid.',
                'qty_approved.*.required' => 'Kuantitas yang disetujui wajib diisi.',
                'qty_approved.*.numeric' => 'Kuantitas yang disetujui harus berupa angka.',
                'qty_approved.*.min' => 'Kuantitas yang disetujui tidak boleh 0 atau negatif.',
            ]);
        }

        $note = $request->input('revision_note'); // Tangkap catatan manager

        // 1. DITOLAK
        if ($action == 'reject') {
            $po->update(['status' => 'Rejected', 'user_approved_id' => Auth::id(), 'revision_note' => $note]);
            return back()->with('success', 'PO telah ditolak.');
        }

        // 2. DISETUJUI SEMUA
        if ($action == 'approve') {
            foreach ($po->details as $detail) {
                $detail->update(['qty_approved' => $detail->qty_ordered]);
            }
            $po->update(['status' => 'Approved', 'user_approved_id' => Auth::id(), 'revision_note' => $note]);
            return back()->with('success', 'Semua item di PO disetujui sepenuhnya.');
        }

        // 3. MINTA REVISI (SETUJUI SEBAGIAN)
        if ($action == 'revise') {
            $totalAmount = 0;
            foreach ($request->qty_approved as $detailId => $qty) {
                $detail = PurchaseOrderDetail::find($detailId);
                if ($detail) {
                    // Sekarang $qty bisa lebih besar dari $detail->qty_ordered
                    $approvedQty = $qty !== null ? $qty : 0;
                    $newSubtotal = $approvedQty * $detail->price_per_unit;

                    $detail->update([
                        'qty_approved' => $approvedQty,
                        'total_price' => $newSubtotal
                    ]);
                    $totalAmount += $newSubtotal;
                }
            }

            $po->update([
                'status' => 'Need Revision',
                'total_amount' => $totalAmount,
                'user_approved_id' => Auth::id(),
                'revision_note' => $note
            ]);

            return back()->with('success', 'PO telah disesuaikan oleh Manager dan dikirim untuk revisi.');
        }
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

    public function resubmit(Request $request, $id)
    {
        $po = PurchaseOrder::findOrFail($id);

        $totalAmount = 0;
        if ($request->has('qty_ordered')) {
            foreach ($request->qty_ordered as $detailId => $qty) {
                $detail = PurchaseOrderDetail::find($detailId);
                if ($detail) {
                    $newQty = $qty !== null ? $qty : 0;
                    $newSubtotal = $newQty * $detail->price_per_unit;

                    // Update detail: Set request qty baru, dan kosongkan qty_approved sebelumnya
                    $detail->update([
                        'qty_ordered' => $newQty,
                        'qty_approved' => null,
                        'total_price' => $newSubtotal
                    ]);
                    $totalAmount += $newSubtotal;
                }
            }
        }

        // Tangkap pesan balasan dari staff (jika ada)
        $staffNote = $request->input('staff_note');
        $finalNote = $staffNote ? "Balasan Staff: " . $staffNote : $po->revision_note;

        $po->update([
            'status' => 'Submitted', // Kembali ke meja Manager
            'total_amount' => $totalAmount,
            'revision_note' => $finalNote // Timpa pesan sebelumnya dengan balasan staff
        ]);

        return back()->with('success', 'PO berhasil direvisi dan diajukan ulang ke Manager.');
    }

    public function updatePayment(Request $request, $id)
    {
        $po = PurchaseOrder::findOrFail($id);
        $po->update(['payment_status' => $request->payment_status]);
        return back()->with('success', 'Status Keuangan PO berhasil diperbarui!');
    }

    // ==========================================
    // FUNGSI BULK ACTION: BATALKAN BANYAK PO
    // ==========================================
    public function bulkCancel(Request $request)
    {
        $request->validate([
            'po_ids' => 'required|array|min:1'
        ], [
            'po_ids.required' => 'Minimal pilih 1 Purchase Order.',
            'po_ids.array' => 'Format data Purchase Order tidak valid.',
            'po_ids.min' => 'Minimal pilih 1 Purchase Order.'
        ]);

        DB::beginTransaction();
        try {
            // Update semua PO yang ID-nya dikirim dan statusnya BUKAN Selesai
            PurchaseOrder::whereIn('id', $request->po_ids)
                ->where('status', '!=', 'Selesai')
                ->update(['status' => 'Rejected']); // Gunakan 'Rejected' atau 'Dibatalkan' sesuai ENUM di database-mu

            DB::commit();
            return back()->with('success', count($request->po_ids) . ' PO terpilih berhasil dibatalkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
