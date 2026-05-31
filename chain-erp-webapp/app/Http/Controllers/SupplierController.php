<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Models\Product; // Pastikan Product di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::with('contacts')->latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function show(Supplier $supplier)
    {
        // Load data supplier beserta kontak DAN produknya
        $supplier->load(['contacts', 'products']);
        return view('suppliers.show', compact('supplier'));
    }

    public function create()
    {
        $products = Product::all(); // Ambil semua produk untuk dipilih
        return view('suppliers.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code',
            'name' => 'required|string|max:255',
            'contacts.*.contact_person' => 'required|string|max:255',
            'contacts.*.phone' => 'required|string|max:20',
            'product_ids' => 'nullable|array', // Validasi array produk
            'product_ids.*' => 'exists:products,id'
        ], [
            'code.required' => 'Kode supplier wajib diisi.',
            'code.unique' => 'Kode supplier sudah terdaftar.',
            'name.required' => 'Nama supplier wajib diisi.',
            'name.max' => 'Nama supplier maksimal 255 karakter.',
            'contacts.*.contact_person.required' => 'Nama kontak person wajib diisi.',
            'contacts.*.phone.required' => 'Nomor telepon kontak person wajib diisi.',
            'product_ids.array' => 'Format pilihan produk tidak valid.',
            'product_ids.*.exists' => 'Produk yang dipilih tidak ditemukan di sistem.'
        ]);

        DB::beginTransaction();
        try {
            $supplier = Supplier::create([
                'code' => $request->code,
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
            ]);

            // Simpan Relasi Produk yang disediakan
            if ($request->has('product_ids')) {
                $supplier->products()->attach($request->product_ids);
            }

            if ($request->has('contacts')) {
                foreach ($request->contacts as $contact) {
                    $supplier->contacts()->create($contact);
                }
            }

            DB::commit();
            return redirect()->route('suppliers.index')->with('success', 'Data Supplier & Kontak berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function edit(Supplier $supplier)
    {
        $supplier->load(['contacts', 'products']); // Load produk yang sudah terhubung
        $products = Product::all();
        return view('suppliers.edit', compact('supplier', 'products'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code,' . $supplier->id,
            'name' => 'required|string|max:255',
            'contacts.*.contact_person' => 'required|string|max:255',
            'contacts.*.phone' => 'required|string|max:20',
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id'
        ]);

        DB::beginTransaction();
        try {
            $supplier->update([
                'code' => $request->code,
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
            ]);

            // Sync otomatis menghapus relasi lama & memasukkan yang baru dipilih
            $supplier->products()->sync($request->product_ids ?? []);

            $supplier->contacts()->delete();
            if ($request->has('contacts')) {
                foreach ($request->contacts as $contact) {
                    $supplier->contacts()->create($contact);
                }
            }

            DB::commit();
            return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(Supplier $supplier)
    {
        try {
            $supplier->delete();
            return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: Supplier ini sedang digunakan pada data Purchase Order.');
        }
    }
}
