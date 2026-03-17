<?php

namespace App\Http\Controllers;

use App\Models\QcInspection;
use App\Models\InboundDelivery;
use App\Models\Product;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InboundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { {
            $inbounds = InboundDelivery::with('product')->orderBy('created_at', 'desc')->get();
            return view('inbound.index', compact('inbounds'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('inbound.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference_number' => 'required|string|max:255|unique:inbound_deliveries,reference_number',
            'reference_type' => 'required|in:Purchase Order,Production Order',
            'product_id' => 'required|exists:products,id',
            'expected_qty' => 'required|integer|min:1',
            'received_date' => 'required|date',
        ], [
            'reference_number.unique' => 'Nomor Referensi ini sudah pernah diinput sebelumnya.',
        ]);
        InboundDelivery::create($validated);
        return redirect()->route('inbound.index')->with('success', 'Data Inbound berhasil dicatat dan menunggu proses QC.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $inbound = InboundDelivery::with('product', 'qc_inspection')->findOrFail($id);
        $raks = Rak::where('status', 'Tersedia')->get();
        return view('inbound.show', compact('inbound', 'raks'));
    }

    public function processQc(Request $request, $id)
    {
        $inbound = InboundDelivery::findOrFail($id);

        $request->validate([
            'qty_pass' => 'required|integer|min:0',
            'qty_reject' => 'required|integer|min:0',
            'notes' => 'nullable|string',
            'rak_id' => 'required_if:qty_pass,>,0'
        ], [
            'rak_id.required_if' => 'Anda wajib memilih Lokasi Rak untuk menyimpan barang yang lolos QC.'
        ]);

        DB::beginTransaction();
        try {
            QcInspection::create([
                'inbound_delivery_id' => $inbound->id,
                'qty_pass' => $request->qty_pass,
                'qty_reject' => $request->qty_reject,
                'notes' => $request->notes,
            ]);

            $inbound->update(['status' => 'Completed']);

            if ($request->qty_pass > 0) {
                $rak = Rak::findOrFail($request->rak_id);

                $existingStok = $rak->products()->where('product_id', $inbound->product_id)->first();

                if ($existingStok) {
                    $stokBaru = $existingStok->pivot->qty + $request->qty_pass;
                    $rak->products()->updateExistingPivot($inbound->product_id, ['qty' => $stokBaru]);
                } else {
                    $rak->products()->attach($inbound->product_id, ['qty' => $request->qty_pass]);
                }
            }

            DB::commit();
            return redirect()->route('inbound.index')->with('success', 'QC Selesai! Barang yang lolos berhasil disimpan ke Rak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
