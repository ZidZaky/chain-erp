<?php

namespace App\Http\Controllers;

use App\Models\BomHeader;
use App\Models\BomDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BomController extends Controller
{
    // FR10: Halaman Index (List BOM)
    public function index()
    {
        $boms = BomHeader::with('product')->latest()->get();
        return view('bom.index', compact('boms'));
    }

    // FR10: Menampilkan form tambah BOM
    public function create()
    {
        $finishedGoods = Product::where('type', 'Finished Good')->get();

        $materials = Product::where('type', 'Raw Material')->with('unit')->get();

        return view('bom.create', compact('finishedGoods', 'materials'));
    }

    // FR10: Simpan Struktur BOM
    public function store(Request $request)
    {
        $request->validate([
            'bom_code' => 'required|unique:bom_headers,bom_code',
            'product_id' => 'required|exists:products,id',
            'material_id' => 'required|array|min:1', // Harus ada minimal 1 material
            'quantity' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Header
            $bomHeader = BomHeader::create([
                'bom_code' => $request->bom_code,
                'product_id' => $request->product_id,
                'notes' => $request->notes,
                'is_active' => true,
            ]);

            // 2. Simpan Details (Looping array material yang diinput)
            foreach ($request->material_id as $key => $materialId) {
                BomDetail::create([
                    'bom_header_id' => $bomHeader->id,
                    'material_id' => $materialId,
                    'quantity' => $request->quantity[$key],
                ]);
            }

            DB::commit();
            return redirect()->route('bom.index')->with('success', 'BOM berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // FR12: Lihat Detail / Visualisasi Hierarki BOM
    public function show($id)
    {
        $bom = BomHeader::with(['product.unit', 'bomDetails.material.unit'])->findOrFail($id);
        return view('bom.show', compact('bom'));
    }

    // FR11: Edit Komposisi BOM
    public function edit($id)
    {
        $bom = BomHeader::with('bomDetails')->findOrFail($id);
        $finishedGoods = Product::where('type', 'Finished Good')->get();
        $materials = Product::where('type', 'Raw Material')->with('unit')->get();

        return view('bom.edit', compact('bom', 'finishedGoods', 'materials'));
    }

    // FR11: Update Komposisi
    public function update(Request $request, $id)
    {
        $bomHeader = BomHeader::findOrFail($id);

        $request->validate([
            'bom_code' => 'required|unique:bom_headers,bom_code,' . $id,
            'material_id' => 'required|array|min:1',
            'quantity' => 'required|array|min:1',
        ]);

        DB::beginTransaction();
        try {
            $bomHeader->update([
                'bom_code' => $request->bom_code,
                'notes' => $request->notes,
                'is_active' => $request->is_active ?? true,
            ]);

            // Hapus detail lama, masukkan yang baru (cara paling aman & mudah untuk update komposisi)
            $bomHeader->bomDetails()->delete();

            foreach ($request->material_id as $key => $materialId) {
                BomDetail::create([
                    'bom_header_id' => $bomHeader->id,
                    'material_id' => $materialId,
                    'quantity' => $request->quantity[$key],
                ]);
            }

            DB::commit();
            return redirect()->route('bom.index')->with('success', 'BOM berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat update.');
        }
    }

    // FR13: Duplikasi BOM
    public function duplicate($id)
    {
        $oldBom = BomHeader::with('bomDetails')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Replikasi Header
            $newBom = $oldBom->replicate();
            $newBom->bom_code = $oldBom->bom_code . '-COPY-' . time();

            // HAPUS ATAU COMMENT BARIS INI:
            // $newBom->product_id = null;

            // Tambahkan baris ini: Jadikan duplikatnya "Tidak Aktif" secara default
            $newBom->is_active = false;

            $newBom->save();

            // Replikasi Details (Tetap sama)
            foreach ($oldBom->bomDetails as $detail) {
                $newDetail = $detail->replicate();
                $newDetail->bom_header_id = $newBom->id;
                $newDetail->save();
            }

            DB::commit();
            return redirect()->route('bom.edit', $newBom->id)->with('success', 'BOM berhasil diduplikasi. Silakan sesuaikan resepnya.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('bom.index')->with('error', 'Gagal menduplikasi BOM: ' . $e->getMessage()); // Tambahkan getMessage() biar kelihatan error aslinya kalau gagal
        }
    }

    public function destroy($id)
    {
        $bom = BomHeader::findOrFail($id);
        $bom->delete(); // Pastikan ada konfirmasi jika BOM ini sudah dipakai di MRP
        return back()->with('success', 'BOM dihapus!');
    }
}
