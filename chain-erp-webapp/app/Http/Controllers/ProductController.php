<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Unit;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // PERBAIKAN: Wajib untuk upload file

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('unit')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['unit', 'suppliers']);
        return view('products.show', compact('product'));
    }

    public function create()
    {
        $units = Unit::all();
        $suppliers = Supplier::all();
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
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'supplier_ids' => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
            'qc_image_primary' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'qc_image_secondary' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'qc_checklist_items' => 'nullable|array'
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
            'supplier_ids.*.exists' => 'Supplier yang dipilih tidak ditemukan.',
            'qc_image_primary.image' => 'File gambar utama tidak valid.',
            'qc_image_primary.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->except(['supplier_ids', 'qc_checklist_items']);

            // PERBAIKAN: Proses Upload File Gambar QC
            if ($request->hasFile('qc_image_primary')) {
                $data['qc_image_primary'] = $request->file('qc_image_primary')->store('qc_images', 'public');
            }
            if ($request->hasFile('qc_image_secondary')) {
                $data['qc_image_secondary'] = $request->file('qc_image_secondary')->store('qc_images', 'public');
            }

            // PERBAIKAN: Proses Array Kriteria Kelulusan menjadi JSON
            if ($request->has('qc_checklist_items')) {
                $checklists = array_filter($request->qc_checklist_items, function ($val) {
                    return !is_null($val) && trim($val) !== '';
                });
                $data['qc_checklist'] = json_encode(array_values($checklists));
            }

            // Simpan produk
            $product = Product::create($data);

            if ($request->has('supplier_ids')) {
                $product->suppliers()->attach($request->supplier_ids);
            }

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Produk/Material dan Standar QC berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $product->load('suppliers');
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
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'supplier_ids' => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
            'qc_image_primary' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'qc_image_secondary' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'qc_checklist_items' => 'nullable|array'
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
            'supplier_ids.*.exists' => 'Supplier yang dipilih tidak ditemukan.',
            'qc_image_primary.image' => 'File gambar utama tidak valid.',
            'qc_image_primary.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->except(['supplier_ids', 'qc_checklist_items']);

            // PERBAIKAN: Update File Gambar (Hapus file lama dari storage jika diganti)
            if ($request->hasFile('qc_image_primary')) {
                if ($product->qc_image_primary) {
                    Storage::disk('public')->delete($product->qc_image_primary);
                }
                $data['qc_image_primary'] = $request->file('qc_image_primary')->store('qc_images', 'public');
            }
            if ($request->hasFile('qc_image_secondary')) {
                if ($product->qc_image_secondary) {
                    Storage::disk('public')->delete($product->qc_image_secondary);
                }
                $data['qc_image_secondary'] = $request->file('qc_image_secondary')->store('qc_images', 'public');
            }

            // PERBAIKAN: Update Checklist Kriteria
            if ($request->has('qc_checklist_items')) {
                $checklists = array_filter($request->qc_checklist_items, function ($val) {
                    return !is_null($val) && trim($val) !== '';
                });
                $data['qc_checklist'] = json_encode(array_values($checklists));
            } else {
                $data['qc_checklist'] = json_encode([]); // Kosongkan jika dihapus semua
            }

            $product->update($data);
            $product->suppliers()->sync($request->supplier_ids ?? []);

            DB::commit();
            return redirect()->route('products.index')->with('success', 'Data produk dan Standar Mutu QC berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Product $product)
    {
        try {
            // PERBAIKAN: Hapus file foto dari folder penyimpanan secara otomatis jika produk dihapus
            if ($product->qc_image_primary) {
                Storage::disk('public')->delete($product->qc_image_primary);
            }
            if ($product->qc_image_secondary) {
                Storage::disk('public')->delete($product->qc_image_secondary);
            }

            $product->delete();
            return redirect()->route('products.index')->with('success', 'Data berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1] ?? $e->getCode();
            if ($errorCode == 1451 || $errorCode === '23000' || $e->getCode() == 23000 || str_contains($e->getMessage(), 'foreign key constraint')) {
                return redirect()->route('products.index')->with('error', 'Gagal menghapus! Material/Produk ini tidak bisa dihapus karena masih digunakan di menu lain (seperti BOM, PO, atau Stok Rak).');
            }
            return redirect()->route('products.index')->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
