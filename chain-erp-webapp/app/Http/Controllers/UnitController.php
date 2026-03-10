<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    // Menampilkan daftar Satuan (UoM)
    public function index()
    {
        $units = Unit::latest()->get();
        return view('units.index', compact('units'));
    }

    // Halaman form tambah
    public function create()
    {
        return view('units.create');
    }

    // Menyimpan data ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10', // Maksimal 10 karakter untuk simbol (contoh: Pcs, Kg)
        ]);

        Unit::create($request->all());

        return redirect()->route('units.index')->with('success', 'Satuan (UoM) berhasil ditambahkan!');
    }

    // Halaman form edit
    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    // Mengupdate data di database
    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
        ]);

        $unit->update($request->all());

        return redirect()->route('units.index')->with('success', 'Satuan (UoM) berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy(Unit $unit)
    {
        // Peringatan: Jika unit ini sudah dipakai oleh material, sebaiknya jangan langsung dihapus
        // Tapi karena kamu sudah pasang onDelete('cascade') di migration, materialnya akan ikut terhapus.
        $unit->delete();

        return redirect()->route('units.index')->with('success', 'Satuan (UoM) berhasil dihapus!');
    }
}
