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
            'symbol' => 'required|string|max:10|unique:units,symbol', // Maksimal 10 karakter untuk simbol (contoh: Pcs, Kg)
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.max' => 'Nama satuan maksimal 255 karakter.',
            'symbol.required' => 'Simbol satuan wajib diisi.',
            'symbol.max' => 'Simbol satuan maksimal 10 karakter.',
            'symbol.unique' => 'Simbol satuan sudah digunakan.'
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
            'symbol' => 'required|string|max:10|unique:units,symbol,' . $unit->id,
        ], [
            'name.required' => 'Nama satuan wajib diisi.',
            'name.max' => 'Nama satuan maksimal 255 karakter.',
            'symbol.required' => 'Simbol satuan wajib diisi.',
            'symbol.max' => 'Simbol satuan maksimal 10 karakter.',
            'symbol.unique' => 'Simbol satuan sudah digunakan.'
        ]);

        $unit->update($request->all());

        return redirect()->route('units.index')->with('success', 'Satuan (UoM) berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy(Unit $unit)
    {
        try {
            $unit->delete();

            return redirect()->route('units.index')->with('success', 'Satuan (UoM) berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // Kode 23000 adalah standard SQL untuk Integrity Constraint Violation (Data masih terikat)
            if ($e->getCode() == '23000') {
                return redirect()->route('units.index')->with('error', 'Gagal dihapus! Satuan (UoM) ini sedang digunakan oleh satu atau lebih Material/Produk.');
            }

            // Jika ada error database lain
            return redirect()->route('units.index')->with('error', 'Terjadi kesalahan pada database: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Tangkap error sistem umum
            return redirect()->route('units.index')->with('error', 'Gagal menghapus satuan: ' . $e->getMessage());
        }
    }
}
