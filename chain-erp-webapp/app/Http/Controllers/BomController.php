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

        $materials = Product::with('unit')->get();

        return view('bom.create', compact('finishedGoods', 'materials'));
    }

    // FR10: Simpan Struktur BOM
    public function store(Request $request)
    {
        // 1. Buang validasi 'is_active' karena kita akan set otomatis
        $request->validate([
            'bom_code' => 'required|unique:bom_headers,bom_code',
            'product_id' => 'required|exists:products,id',
            'material_id' => 'required|array|min:1',
            'material_id.*' => 'different:product_id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|numeric|gt:0|lt:10000000000000',
        ], [
            'bom_code.required' => 'Kode BOM wajib diisi.',
            'bom_code.unique' => 'Kode BOM sudah digunakan.',
            'product_id.required' => 'Produk jadi wajib dipilih.',
            'product_id.exists' => 'Produk jadi tidak ditemukan.',
            'material_id.required' => 'Material wajib dipilih.',
            'material_id.array' => 'Format data material tidak valid.',
            'material_id.min' => 'Resep minimal harus memiliki 1 material.',
            'material_id.*.different' => 'Produk tidak boleh menjadi material untuk dirinya sendiri.',
            'quantity.required' => 'Kuantitas wajib diisi.',
            'quantity.array' => 'Format data kuantitas tidak valid.',
            'quantity.min' => 'Minimal harus ada 1 kuantitas.',
            'quantity.*.required' => 'Kuantitas penggunaan material wajib diisi.',
            'quantity.*.numeric' => 'Kuantitas penggunaan material harus berupa angka.',
            'quantity.*.gt' => 'Kuantitas penggunaan material harus lebih besar dari 0.',
            'quantity.*.lt' => 'Kuantitas penggunaan material tidak masuk akal (terlalu besar).'
        ]);

        if ($this->checkCircularDependency($request->product_id, $request->material_id)) {
            return back()->with('error', 'Terdapat Circular Dependency: Material yang dipilih pada akhirnya membutuhkan produk ini kembali.')->withInput();
        }

        DB::beginTransaction();
        try {
            // 2. LOGIKA OTOMATIS: Matikan resep lain untuk produk yang sama,
            // karena resep yang baru dibuat ini akan menjadi satu-satunya yang Aktif.
            BomHeader::where('product_id', $request->product_id)
                ->update(['is_active' => false]);

            // 3. Simpan Header (Otomatis Aktif)
            $bomHeader = BomHeader::create([
                'bom_code' => $request->bom_code,
                'product_id' => $request->product_id,
                'notes' => $request->notes,
                'is_active' => true, // SET OTOMATIS TRUE
            ]);

            // 4. Simpan Detail Bahan Baku
            foreach ($request->material_id as $index => $materialId) {
                BomDetail::create([
                    'bom_header_id' => $bomHeader->id,
                    'material_id' => $materialId,
                    'quantity' => $request->quantity[$index],
                ]);
            }

            DB::commit();
            return redirect()->route('bom.index')->with('success', 'Resep baru berhasil dibuat dan otomatis diaktifkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan Resep: ' . $e->getMessage());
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
        $materials = Product::with('unit')->get();

        return view('bom.edit', compact('bom', 'finishedGoods', 'materials'));
    }

    // FR11: Update Komposisi
    public function update(Request $request, $id)
    {
        $bom = BomHeader::findOrFail($id);
        $request->merge(['product_id' => $bom->product_id]);

        $request->validate([
            'bom_code' => 'required|unique:bom_headers,bom_code,' . $id,
            'is_active' => 'required|boolean',
            'material_id' => 'required|array|min:1',
            'material_id.*' => 'different:product_id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|numeric|gt:0|lt:10000000000000',
        ], [
            'bom_code.required' => 'Kode BOM wajib diisi.',
            'bom_code.unique' => 'Kode BOM sudah digunakan.',
            'product_id.required' => 'Produk jadi wajib dipilih.',
            'product_id.exists' => 'Produk jadi tidak ditemukan.',
            'material_id.required' => 'Material wajib dipilih.',
            'material_id.array' => 'Format data material tidak valid.',
            'material_id.min' => 'Resep minimal harus memiliki 1 material.',
            'material_id.*.different' => 'Produk tidak boleh menjadi material untuk dirinya sendiri.',
            'quantity.required' => 'Kuantitas wajib diisi.',
            'quantity.array' => 'Format data kuantitas tidak valid.',
            'quantity.min' => 'Minimal harus ada 1 kuantitas.',
            'quantity.*.required' => 'Kuantitas penggunaan material wajib diisi.',
            'quantity.*.numeric' => 'Kuantitas penggunaan material harus berupa angka.',
            'quantity.*.gt' => 'Kuantitas penggunaan material harus lebih besar dari 0.',
            'quantity.*.lt' => 'Kuantitas penggunaan material tidak masuk akal (terlalu besar).'
        ]);

        if ($this->checkCircularDependency($request->product_id, $request->material_id)) {
            return back()->with('error', 'Terdapat Circular Dependency: Material yang dipilih pada akhirnya membutuhkan produk ini kembali.')->withInput();
        }

        DB::beginTransaction();
        try {
            // LOGIKA PENTING: Jika resep ini diupdate jadi AKTIF, matikan resep lain untuk produk yang sama
            if ($request->is_active) {
                BomHeader::where('product_id', $bom->product_id)
                    ->where('id', '!=', $bom->id) // Kecuali resep yang sedang diedit ini
                    ->update(['is_active' => false]);
            }

            // 1. Update Header
            $bom->update([
                'bom_code' => $request->bom_code,
                'notes' => $request->notes,
                'is_active' => $request->is_active,
            ]);

            // 2. Hapus detail lama, ganti yang baru
            $bom->bomDetails()->delete();
            foreach ($request->material_id as $index => $materialId) {
                BomDetail::create([
                    'bom_header_id' => $bom->id,
                    'material_id' => $materialId,
                    'quantity' => $request->quantity[$index],
                ]);
            }

            DB::commit();
            return redirect()->route('bom.index')->with('success', 'Resep berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui Resep: ' . $e->getMessage());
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
            return redirect()->route('bom.edit', $newBom->id)->with('success', 'Resep berhasil diduplikasi. Silakan sesuaikan resepnya.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('bom.index')->with('error', 'Gagal menduplikasi Resep: ' . $e->getMessage()); // Tambahkan getMessage() biar kelihatan error aslinya kalau gagal
        }
    }

    public function toggleActive($id)
    {
        $bom = BomHeader::findOrFail($id);

        DB::beginTransaction();
        try {
            if (!$bom->is_active) {
                // Jika mau diaktifkan, matikan resep lain dulu
                BomHeader::where('product_id', $bom->product_id)
                    ->where('id', '!=', $bom->id)
                    ->update(['is_active' => false]);

                $bom->is_active = true;
                $message = 'Resep berhasil diaktifkan! Resep lama untuk produk ini otomatis dinonaktifkan.';
            } else {
                // Jika mau dimatikan (Boleh saja tidak ada resep yang aktif sementara)
                $bom->is_active = false;
                $message = 'Resep berhasil dinonaktifkan!';
            }

            $bom->save();
            DB::commit();

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        return redirect()->route('bom.index')->with('error', 'Data resep tidak boleh dihapus untuk menjaga riwayat produksi. Silakan gunakan tombol Nonaktifkan.');
    }

    /**
     * Mencegah Circular Dependency dalam resep (BOM).
     * Contoh: Produk A butuh Produk B, lalu Produk B di set butuh Produk A (Ini tidak boleh).
     */
    private function checkCircularDependency($productId, $materialIds)
    {
        if (empty($materialIds)) return false;

        $stack = $materialIds;
        $visited = [];

        while (!empty($stack)) {
            $currentMaterialId = array_pop($stack);

            if ($currentMaterialId == $productId) {
                return true; // Ditemukan loop / circular dependency
            }

            if (in_array($currentMaterialId, $visited)) {
                continue;
            }
            $visited[] = $currentMaterialId;

            // Cari semua resep untuk material ini (mengantisipasi banyak resep)
            $boms = BomHeader::where('product_id', $currentMaterialId)
                ->with('bomDetails')
                ->get();

            foreach ($boms as $bom) {
                foreach ($bom->bomDetails as $detail) {
                    $stack[] = $detail->material_id;
                }
            }
        }

        return false;
    }
}
