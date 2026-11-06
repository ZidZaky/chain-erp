<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rak;

class RakController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $raks = Rak::with('products')->get();

        foreach ($raks as $rak) {
            $totalTerisi = $rak->products->sum('pivot.qty');
            $rak->persentase = ($rak->kapasitas > 0) ? ($totalTerisi / $rak->kapasitas) * 100 : 0;
        }

        return view('rak.index', compact('raks'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rak.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'kode_rak' => 'required|string|max:255|unique:rak,kode_rak',
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'tipe_rak' => 'required|in:Reguler,Karantina',
            'status' => 'required|in:Tersedia,Penuh,Hampir Penuh,Maintenance',
        ]);

        Rak::create($request->all());
        return redirect()->route('rak.index')->with('success', 'Rak berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rak = Rak::with(['stok_rak.product.unit'])->findOrFail($id);

        return view('rak.view', compact('rak'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rak = Rak::findOrFail($id);
        return view('rak.edit', compact('rak'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rak = Rak::findOrFail($id);

        $request->validate([
            'kode_rak' => 'required|string|max:255|unique:rak,kode_rak,' . $id,
            'nama_rak' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1|max:1000000',
            'tipe_rak' => 'required|in:Reguler,Karantina',
            'status' => 'required|in:Tersedia,Penuh,Hampir Penuh,Maintenance',
        ], [
            'kapasitas.max' => 'Jumlah kapasitas yang Anda masukkan tidak masuk akal untuk ukuran fisik rak gudang.',
            'kapasitas.integer' => 'Kapasitas rak harus berupa angka bulat.',
        ]);

        if ($request->status === 'Maintenance') {
            $totalBarang = $rak->products()->sum('stok_rak.qty');

            if ($totalBarang > 0) {
                return back()->withErrors([
                    'global_error' => "Gagal! Rak [{$rak->kode_rak}] tidak bisa diubah ke status Maintenance karena masih berisi {$totalBarang} barang. Kosongkan rak terlebih dahulu!"
                ])->withInput();
            }
        }

        if ($rak->tipe_rak !== $request->tipe_rak) {
            $totalBarangTipe = $rak->products()->sum('stok_rak.qty');

            if ($totalBarangTipe > 0) {
                return back()->withErrors([
                    'global_error' => "Gagal mengubah tipe rak! Rak [{$rak->kode_rak}] tidak bisa diubah dari Tipe {$rak->tipe_rak} menjadi Tipe {$request->tipe_rak} karena masih menyimpan {$totalBarangTipe} barang di dalamnya. Kosongkan rak terlebih dahulu!"
                ])->withInput();
            }
        }

        $rak->update($request->all());

        return redirect()->route('rak.index')->with('success', 'Data rak berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rak = Rak::with('stok_rak')->findOrFail($id);

        $totalBarang = $rak->stok_rak->sum('qty');

        if ($totalBarang > 0) {
            return redirect()->route('rak.index')->with('error', "Gagal! Rak [{$rak->kode_rak}] tidak bisa dihapus karena masih berisi {$totalBarang} unit barang. Kosongkan rak terlebih dahulu!");
        }

        // Hapus relasi stok_rak (jika ada pivot dengan qty 0) lalu hapus rak
        $rak->stok_rak()->delete();
        $rak->delete();

        return redirect()->route('rak.index')->with('success', "Rak [{$rak->kode_rak}] berhasil dihapus.");
    }
}
