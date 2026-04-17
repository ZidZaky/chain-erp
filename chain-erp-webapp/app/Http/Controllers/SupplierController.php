<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierContact; // Pastikan ini di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        // Ambil data supplier beserta relasi kontaknya
        $suppliers = Supplier::with('contacts')->latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function show(Supplier $supplier)
    {
        // Load data supplier beserta semua kontaknya
        $supplier->load('contacts');
        return view('suppliers.show', compact('supplier'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code',
            'name' => 'required|string|max:255',
            'contacts.*.contact_person' => 'required|string|max:255',
            'contacts.*.phone' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat Supplier Induk
            $supplier = Supplier::create([
                'code' => $request->code,
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
            ]);

            // 2. Looping array kontak dari form dan simpan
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
        $supplier->load('contacts'); // Load relasi kontak saat edit
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'code' => 'required|unique:suppliers,code,' . $supplier->id,
            'name' => 'required|string|max:255',
            'contacts.*.contact_person' => 'required|string|max:255',
            'contacts.*.phone' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update data induk
            $supplier->update([
                'code' => $request->code,
                'name' => $request->name,
                'address' => $request->address,
                'city' => $request->city,
            ]);

            // 2. Hapus kontak lama, lalu masukkan yang baru (Sync cara cepat)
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
        // Logic destroy tetap sama seperti sebelumnya
        try {
            $supplier->delete();
            return redirect()->route('suppliers.index')->with('success', 'Data Supplier berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: Supplier ini sedang digunakan pada data Purchase Order.');
        }
    }
}
