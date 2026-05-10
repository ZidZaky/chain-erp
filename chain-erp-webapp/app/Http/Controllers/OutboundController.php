<?php

namespace App\Http\Controllers;

use App\Models\OutboundDelivery;
use App\Models\OutboundDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OutboundController extends Controller
{
    public function index()
    {
        $outbounds = OutboundDelivery::orderBy('created_at', 'desc')->get();
        return view('outbound.index', compact('outbounds'));
    }

    public function create()
    {
        // 1. Generate Auto-numbering: OUT-YYYYMMDD-XXX
        $today = now()->format('Ymd');
        $lastOutbound = OutboundDelivery::whereDate('created_at', now()->today())->orderBy('id', 'desc')->first();

        $urut = $lastOutbound ? ((int) substr($lastOutbound->outbound_number, -3)) + 1 : 1;
        $outboundNumber = 'OUT-' . $today . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

        // 2. Ambil produk yang stoknya lebih dari 0 (menggunakan withSum dari relasi stok_rak)
        $products = Product::withSum('stok_rak as total_stock', 'qty')
            ->having('total_stock', '>', 0)
            ->get();

        return view('outbound.create', compact('outboundNumber', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'required|string|max:255',
            'shipping_address' => 'required|string',
            'shipping_date' => 'required|date',
            'products' => 'required|array|min:1',
            'products.*' => 'required|exists:products,id',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Generate ulang nomor untuk menghindari duplikasi saat banyak user submit bersamaan
            $today = now()->format('Ymd');
            $lastOutbound = OutboundDelivery::whereDate('created_at', now()->today())->lockForUpdate()->orderBy('id', 'desc')->first();
            $urut = $lastOutbound ? ((int) substr($lastOutbound->outbound_number, -3)) + 1 : 1;
            $outboundNumber = 'OUT-' . $today . '-' . str_pad($urut, 3, '0', STR_PAD_LEFT);

            // 1. Simpan Header Outbound
            $outbound = OutboundDelivery::create([
                'outbound_number' => $outboundNumber,
                'recipient_name' => $request->recipient_name,
                'shipping_address' => $request->shipping_address,
                'shipping_date' => $request->shipping_date,
                'driver_name' => $request->driver_name,
                'user_id' => auth()->id() ?? 1, // Pastikan ada user login
                'status' => 'Pending',
                'notes' => $request->notes,
            ]);

            // 2. Simpan Detail Item
            foreach ($request->products as $index => $productId) {
                // Validasi Stok di Server (Opsional tapi direkomendasikan)
                $product = Product::withSum('stok_rak as total_stock', 'qty')->findOrFail($productId);
                if ($request->qty[$index] > $product->total_stock) {
                    throw new \Exception("Stok untuk produk {$product->name} tidak mencukupi. Sisa stok: {$product->total_stock}");
                }

                OutboundDetail::create([
                    'outbound_delivery_id' => $outbound->id,
                    'product_id' => $productId,
                    'qty_requested' => $request->qty[$index],
                    'qty_picked' => 0,
                ]);
            }

            DB::commit();
            return redirect()->route('outbound.index')->with('success', 'Draft Outbound berhasil dibuat. Menunggu proses Picking.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        // Load data outbound beserta detail item, produk, dan lokasi raknya
        $outbound = OutboundDelivery::with(['details.product.stok_rak.rak'])->findOrFail($id);

        return view('outbound.show', compact('outbound'));
    }

    public function confirmPicking(Request $request, $id)
    {
        $request->validate([
            'picked_qty' => 'required|array',
            'picked_qty.*' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $outbound = OutboundDelivery::findOrFail($id);

            // Jika statusnya sudah lewat dari Pending, tolak aksi ini
            if ($outbound->status !== 'Pending') {
                throw new \Exception("Picking sudah dilakukan atau pesanan sudah dibatalkan.");
            }

            // Update setiap detail item dengan jumlah aktual yang diambil
            foreach ($request->picked_qty as $detailId => $qty) {
                $detail = OutboundDetail::findOrFail($detailId);

                // Validasi agar tidak mengambil lebih dari yang diminta
                if ($qty > $detail->qty_requested) {
                    throw new \Exception("Jumlah yang diambil untuk produk {$detail->product->name} melebihi permintaan!");
                }

                $detail->update(['qty_picked' => $qty]);
            }

            // Ubah status menjadi Packing (Sedang Dikemas)
            $outbound->update(['status' => 'Packing']);

            DB::commit();
            return redirect()->route('outbound.show', $id)->with('success', 'Picking selesai! Barang siap untuk di-Packing.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmShipping($id)
    {
        DB::beginTransaction();
        try {
            $outbound = \App\Models\OutboundDelivery::with('details.product')->findOrFail($id);

            if ($outbound->status !== 'Packing') {
                throw new \Exception("Pengiriman hanya bisa dikonfirmasi jika status pesanan sedang Packing.");
            }

            $hasBackorder = false;
            $backorderDetails = []; // Array penampung barang kurang

            foreach ($outbound->details as $detail) {
                // 1. POTONG STOK (Hanya untuk barang yang berhasil di-pick)
                if ($detail->qty_picked > 0) {
                    $qtyToDeduct = $detail->qty_picked;

                    // Ambil stok di rak dengan metode FIFO (rak terlama)
                    $stokRaks = \App\Models\StokRak::where('product_id', $detail->product_id)
                        ->where('qty', '>', 0)
                        ->orderBy('id', 'asc')
                        ->lockForUpdate()
                        ->get();

                    foreach ($stokRaks as $stok) {
                        if ($qtyToDeduct <= 0)
                            break;

                        if ($stok->qty >= $qtyToDeduct) {
                            // PERBAIKAN: Jangan pakai decrement() agar Observer terpanggil
                            $stok->qty -= $qtyToDeduct;
                            $stok->save();

                            $qtyToDeduct = 0;
                        } else {
                            $qtyToDeduct -= $stok->qty;
                            $stok->update(['qty' => 0]); // update() sudah otomatis memanggil Observer
                        }
                    }

                    if ($qtyToDeduct > 0) {
                        throw new \Exception("Stok di rak tidak mencukupi untuk memotong {$detail->qty_picked} unit produk {$detail->product->name}.");
                    }
                }

                // 2. DETEKSI SHORTAGE (Kekurangan Barang)
                $shortage = $detail->qty_requested - $detail->qty_picked;
                if ($shortage > 0) {
                    $hasBackorder = true;
                    // Simpan data barang yang kurang ke dalam array
                    $backorderDetails[] = [
                        'product_id' => $detail->product_id,
                        'qty_requested' => $shortage,
                    ];
                }
            }

            // 3. UBAH STATUS PESANAN UTAMA JADI SHIPPED
            $outbound->update(['status' => 'Shipped']);

            // 4. LOGIKA AUTO-CREATE BACKORDER (Jika ada barang kurang)
            if ($hasBackorder) {
                // Bersihkan nomor dari suffix '-B' sebelumnya (jaga-jaga jika backorder dari backorder)
                $baseNumber = explode('-B', $outbound->outbound_number)[0];

                // Hitung sudah berapa kali pesanan ini di-backorder
                $existingBackorders = \App\Models\OutboundDelivery::where('outbound_number', 'like', $baseNumber . '-B%')->count();
                $newOutboundNumber = $baseNumber . '-B' . ($existingBackorders + 1); // Contoh: OUT-20260423-001-B1

                $newOutbound = \App\Models\OutboundDelivery::create([
                    'outbound_number' => $newOutboundNumber,
                    'recipient_name' => $outbound->recipient_name,
                    'shipping_address' => $outbound->shipping_address,
                    'shipping_date' => $outbound->shipping_date, // Bisa Anda ganti ke null atau besok jika mau
                    'driver_name' => $outbound->driver_name,
                    'status' => 'Pending', // Kembali ke antrean awal Gudang
                    'user_id' => auth()->id() ?? $outbound->user_id,
                    'notes' => "BACKORDER dari pengiriman {$outbound->outbound_number}. " . $outbound->notes,
                ]);

                foreach ($backorderDetails as $item) {
                    \App\Models\OutboundDetail::create([
                        'outbound_delivery_id' => $newOutbound->id,
                        'product_id' => $item['product_id'],
                        'qty_requested' => $item['qty_requested'],
                        'qty_picked' => 0, // Reset ke 0 agar di-pick ulang nanti
                    ]);
                }
            }

            DB::commit();

            $message = 'Barang berhasil dikirim dan stok telah terpotong otomatis.';
            if ($hasBackorder) {
                $message .= ' Sistem juga telah membuat dokumen Backorder baru untuk sisa barang yang kurang.';
            }

            return redirect()->route('outbound.show', $id)->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function printDeliveryNote($id)
    {
        $outbound = \App\Models\OutboundDelivery::with(['details.product', 'user'])->findOrFail($id);

        return view('outbound.print_delivery', compact('outbound'));
    }
}
