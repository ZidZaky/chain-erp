<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Unit;
use App\Models\Supplier; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('unit')->latest()->get();
        return view('products.index', compact('products'));
    }

    // TAMPILKAN DETAIL PRODUK BESERTA SUPPLIERNYA
    public function show(Product $product)
    {
        // Load relasi unit dan suppliers
        $product->load(['unit', 'suppliers']);
        // Kita menggunakan nama file show.blade.php karena ini standar Laravel Resource
        return view('products.show', compact('product'));
    }

    public function create()
    {
        $units = Unit::all();
        $suppliers = Supplier::all(); // Ambil data supplier
        return view('products.create', compact('units', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|unique:products,sku',
            'name' => 'required|string|max:255',
            'type' => 'required|in:Raw Material,Finished Good',
            'unit_id' => 'required|exists:units,id',
            'min_stock' => 'required|numeric|min:0',
            'supplier_ids' => 'nullable|array', // Validasi array supplier
            'supplier_ids.*' => 'exists:suppliers,id'
        ], [
            'sku.required' => 'SKU / Kode barang wajib diisi.',
            'sku.unique' => 'SKU / Kode barang sudah terdaftar.',
            'name.required' => 'Nama barang wajib diisi.',
            'name.max' => 'Nama barang maksimal 255 karakter.',
            'type.required' => 'Tipe barang wajib dipilih.',
            'type.in' => 'Tipe barang tidak valid.',
            'unit_id.required' => 'Satuan (UoM) wajib dipilih.',
            'unit_id.exists' => 'Satuan (UoM) tidak ditemukan.',
            'min_stock.required' => 'Batas minimal stok wajib diisi.',
            'min_stock.numeric' => 'Batas minimal stok harus berupa angka.',
            'min_stock.min' => 'Batas minimal stok tidak boleh kurang dari 0.',
            'supplier_ids.array' => 'Format data supplier tidak valid.',
            'supplier_ids.*.exists' => 'Supplier yang dipilih tidak ditemukan.'
        ]);

        DB::beginTransaction();
        try {
            // Simpan produk
            $product = Product::create($request->except('supplier_ids'));

            // Simpan relasi supplier ke pivot table
            if ($request->has('supplier_ids')) {
                $product->suppliers()->attach($request->supplier_ids);
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk/Material berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $product->load('suppliers'); // Load supplier yang sudah dipilih
        $units = Unit::all();
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'units', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:Raw Material,Finished Good',
            'unit_id' => 'required|exists:units,id',
            'min_stock' => 'required|numeric|min:0',
            'supplier_ids' => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id'
        ], [
            'sku.required' => 'SKU / Kode barang wajib diisi.',
            'sku.unique' => 'SKU / Kode barang sudah terdaftar.',
            'name.required' => 'Nama barang wajib diisi.',
            'name.max' => 'Nama barang maksimal 255 karakter.',
            'type.required' => 'Tipe barang wajib dipilih.',
            'type.in' => 'Tipe barang tidak valid.',
            'unit_id.required' => 'Satuan (UoM) wajib dipilih.',
            'unit_id.exists' => 'Satuan (UoM) tidak ditemukan.',
            'min_stock.required' => 'Batas minimal stok wajib diisi.',
            'min_stock.numeric' => 'Batas minimal stok harus berupa angka.',
            'min_stock.min' => 'Batas minimal stok tidak boleh kurang dari 0.',
            'supplier_ids.array' => 'Format data supplier tidak valid.',
            'supplier_ids.*.exists' => 'Supplier yang dipilih tidak ditemukan.'
        ]);

        DB::beginTransaction();
        try {
            $product->update($request->except('supplier_ids'));

            // Sync otomatis menghapus relasi lama dan mengganti dengan yang baru
            $product->suppliers()->sync($request->supplier_ids ?? []);

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Data berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        try {
            // Coba hapus produk
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Data berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1] ?? $e->getCode();
            // Tangkap error database (Error code 23000 adalah Integrity Constraint Violation)
            if ($errorCode == 1451 || $errorCode === '23000' || $e->getCode() == 23000 || str_contains($e->getMessage(), 'foreign key constraint')) {
                return redirect()->route('products.index')->with('error', 'Gagal menghapus! Material/Produk ini tidak bisa dihapus karena masih digunakan di menu lain (seperti BOM, PO, atau Stok Rak).');
            }

            // Jika ada error database lain
            return redirect()->route('products.index')->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Tangkap error umum lainnya
            return redirect()->route('products.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
