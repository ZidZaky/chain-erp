<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Tampilkan Daftar Supplier (FR22)
    public function index()
    {
        $suppliers = Supplier::latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    // Tampilkan Form Tambah
    public function create()
    {
        return view('suppliers.create');
    }

    // Simpan Data Supplier Baru
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        Supplier::create($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil ditambahkan!');
    }

    // Tampilkan Form Edit
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // Update Data Supplier
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code,' . $supplier->id,
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $supplier->update($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil diperbarui!');
    }

    // Hapus Data Supplier
    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil dihapus!');
        } catch (\Exception $e) {
            // Error jika supplier ini sudah pernah dipakai transaksi PO
            return back()->with('error', 'Gagal menghapus: Supplier ini sedang digunakan pada data Purchase Order.');
        }
    }
}
