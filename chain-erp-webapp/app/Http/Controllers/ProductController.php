<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // FR09: Lihat Daftar Stok
    public function index()
    {
        // Mengambil data produk beserta relasi unit-nya
        $products = Product::with('unit')->latest()->get();
        return view('products.index', compact('products'));
    }

    // FR07: Halaman Tambah Data
    public function create()
    {
        $units = Unit::all();
        return view('products.create', compact('units'));
    }

    // FR07: Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'sku' => 'required|unique:products,sku',
            'name' => 'required|string|max:255',
            'type' => 'required|in:Raw Material,Finished Good',
            'unit_id' => 'required|exists:units,id',
            'min_stock' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Produk/Material berhasil ditambahkan!');
    }

    // FR08: Halaman Edit
    public function edit(Product $product)
    {
        $units = Unit::all();
        return view('products.edit', compact('product', 'units'));
    }

    // FR08: Update Data
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required|unique:products,sku,' . $product->id,
            'name' => 'required|string|max:255',
            'type' => 'required|in:Raw Material,Finished Good',
            'unit_id' => 'required|exists:units,id',
            'min_stock' => 'required|numeric|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Data berhasil diperbarui!');
    }

    // FR08: Hapus Data
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Data berhasil dihapus!');
    }
}
