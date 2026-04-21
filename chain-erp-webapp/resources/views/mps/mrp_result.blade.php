@extends('layouts.app')
@section('title', 'Hasil Kalkulasi MRP')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Hasil Kalkulasi MRP: <span class="text-primary">{{ \Carbon\Carbon::parse($targetDate)->format('d F Y') }}</span>
        </h3>
        <a href="{{ route('mps.index') }}" class="btn btn-secondary">Kembali ke Daftar MPS</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom fw-bold">
            Rencana Produksi yang Dijalankan
        </div>
        <div class="card-body p-0">
            <table class="table table-borderless mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Rencana</th>
                        <th>Produk Jadi</th>
                        <th>Target Qty</th>
                        <th>Resep yang Dipakai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($plans as $plan)
                        <tr>
                            <td>{{ $plan->mps_code }}</td>
                            <td>{{ $plan->product->sku }} - {{ $plan->product->name }}</td>
                            <td><span class="badge bg-primary fs-6">{{ $plan->qty_plan }}
                                    {{ $plan->product->unit->symbol ?? '' }}</span></td>
                            <td>{{ $plan->bom->bom_code }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <h4 class="mb-3 mt-5">Analisis Ketersediaan Bahan Baku</h4>

    @if (count($shortageList) > 0)
        <div class="alert alert-danger shadow-sm">
            <strong>⚠️ PERHATIAN!</strong> Terdapat bahan baku yang kurang (Shortage) untuk memenuhi rencana produksi di
            atas. Segera lakukan pengadaan (Purchase Order).
        </div>
    @else
        <div class="alert alert-success shadow-sm">
            <strong>✅ AMAN!</strong> Semua bahan baku tersedia di gudang. Produksi dapat segera dijalankan.
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>SKU</th>
                        <th>Nama Material</th>
                        <th class="text-end">Total Kebutuhan (Gross)</th>
                        <th class="text-end">Stok Gudang Saat Ini</th>
                        <th class="text-end">Kekurangan (Shortage)</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materialRequirements as $matId => $data)
                        @php
                            $shortage = $data['total_gross_req'] - $data['current_stock'];
                            $isShort = $shortage > 0;
                        @endphp
                        <tr class="{{ $isShort ? 'table-danger' : '' }}">
                            <td>{{ $data['material']->sku }}</td>
                            <td>{{ $data['material']->name }}</td>
                            <td class="text-end fw-bold">{{ number_format($data['total_gross_req'], 2) }}
                                {{ $data['material']->unit->symbol ?? '' }}</td>
                            <td class="text-end">{{ number_format($data['current_stock'], 2) }}
                                {{ $data['material']->unit->symbol ?? '' }}</td>
                            <td class="text-end fw-bold {{ $isShort ? 'text-danger' : 'text-success' }}">
                                {{ $isShort ? number_format($shortage, 2) : '0' }}
                                {{ $data['material']->unit->symbol ?? '' }}
                            </td>
                            <td class="text-center">
                                @if ($isShort)
                                    <span class="badge bg-danger">Butuh PO</span>
                                @else
                                    <span class="badge bg-success">Tercukupi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
        @if (count($shortageList) > 0)
            @php
                $shortageMaterialIds = [];
                $shortageQuantities = [];
                foreach ($materialRequirements as $matId => $data) {
                    $shortage = $data['total_gross_req'] - $data['current_stock'];
                    if ($shortage > 0) {
                        $shortageMaterialIds[] = $matId;
                        $shortageQuantities[] = $shortage;
                    }
                }

                // Jadikan string agar bisa dikirim lewat URL
                $matQuery = implode(',', $shortageMaterialIds);
                $qtyQuery = implode(',', $shortageQuantities);
            @endphp

            <a href="{{ route('po.smart_create', ['mrp_mats' => $matQuery, 'mrp_qtys' => $qtyQuery]) }}"
                class="btn btn-danger btn-lg shadow">
                🛒 Generate Draft PO (Smart Procurement)
            </a>
        @else
            @php
                $firstMpsId = $plans->first()->id ?? '';
            @endphp

            <a href="{{ route('work-orders.create', ['mps_id' => $firstMpsId]) }}" class="btn btn-success btn-lg shadow">
                🏭 Generate Surat Perintah Kerja (SPK)
            </a>
        @endif
    </div>
@endsection
