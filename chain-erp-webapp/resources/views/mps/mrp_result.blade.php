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
            Rencana Produksi yang Dijalankan (Hari Ini)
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
    
    @if ($reservedPlans->count() > 0)
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-header bg-white border-bottom fw-bold text-warning">
            Rencana Produksi Terdahulu (Mempengaruhi PAB)
        </div>
        <div class="card-body p-3">
             <p class="mb-2 text-muted small">Daftar produksi sebelum tanggal {{ \Carbon\Carbon::parse($targetDate)->format('d F Y') }} yang sudah mengunci (booking) material di gudang.</p>
             <div class="d-flex flex-wrap gap-2">
                 @foreach($reservedPlans as $rp)
                    <span class="badge border border-warning text-dark bg-white">
                        <i class="bi bi-calendar-event text-warning"></i> {{ \Carbon\Carbon::parse($rp->target_date)->format('d M') }}: 
                        {{ $rp->mps_code }} ({{ $rp->qty_plan }} {{ $rp->product->unit->symbol ?? 'Pcs' }})
                    </span>
                 @endforeach
             </div>
        </div>
    </div>
    @endif

    <h4 class="mb-3 mt-4">Analisis Ketersediaan Bahan Baku & PAB</h4>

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
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 30px;"></th>
                        <th>Material</th>
                        <th class="text-end">Kebutuhan Hari Ini</th>
                        <th class="text-end">Stok Fisik Gudang</th>
                        <th class="text-end">Booking (Reserved)</th>
                        <th class="text-end">PAB (Tersedia)</th>
                        <th class="text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materialRequirements as $matId => $data)
                        @php
                            $shortage = $data['total_gross_req'] - $data['pab'];
                            $isShort = $shortage > 0;
                            $unit = $data['material']->unit->symbol ?? '';
                        @endphp
                        {{-- MAIN ROW --}}
                        <tr class="{{ $isShort ? 'table-danger' : '' }}" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $matId }}" style="cursor: pointer;">
                            <td class="text-center text-muted"><small>▼</small></td>
                            <td>
                                <div class="fw-bold">{{ $data['material']->sku }}</div>
                                <div class="text-muted small">{{ $data['material']->name }}</div>
                            </td>
                            <td class="text-end fw-bold">{{ number_format($data['total_gross_req'], 2) }} {{ $unit }}</td>
                            <td class="text-end">{{ number_format($data['current_stock'], 2) }} {{ $unit }}</td>
                            <td class="text-end text-warning">{{ number_format($data['reserved_stock'], 2) }} {{ $unit }}</td>
                            <td class="text-end text-primary fw-bold">{{ number_format($data['pab'], 2) }} {{ $unit }}</td>
                            <td class="text-end">
                                @if ($isShort)
                                    <div class="fw-bold text-danger">-{{ number_format($shortage, 2) }} {{ $unit }}</div>
                                    <span class="badge bg-danger">Butuh PO</span>
                                @else
                                    <div class="fw-bold text-success">Cukup</div>
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                        </tr>
                        
                        {{-- COLLAPSE DETAILS ROW --}}
                        <tr id="collapse-{{ $matId }}" class="collapse bg-light">
                            <td></td>
                            <td colspan="6" class="p-3">
                                <div class="row">
                                    {{-- Kebutuhan Hari Ini Breakdown --}}
                                    <div class="col-md-6 border-end">
                                        <h6 class="fw-bold text-secondary mb-2">Rincian Kebutuhan Hari Ini ({{ \Carbon\Carbon::parse($targetDate)->format('d M') }})</h6>
                                        @if(count($data['target_details']) > 0)
                                            <ul class="list-unstyled mb-0 small">
                                                @foreach($data['target_details'] as $td)
                                                    <li class="d-flex justify-content-between mb-1">
                                                        <span><i class="bi bi-box-seam"></i> {{ $td['mps_code'] }} ({{ $td['product_name'] }})</span>
                                                        <span class="fw-bold">{{ number_format($td['qty'], 2) }} {{ $unit }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted small">- Tidak ada -</span>
                                        @endif
                                    </div>
                                    
                                    {{-- Reserved Breakdown --}}
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-warning mb-2">Rincian Booking / Reserved Stock</h6>
                                        @if(count($data['reserved_details']) > 0)
                                            <ul class="list-unstyled mb-0 small">
                                                @foreach($data['reserved_details'] as $rd)
                                                    <li class="d-flex justify-content-between mb-1">
                                                        <span><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($rd['date'])->format('d M') }} | {{ $rd['mps_code'] }}</span>
                                                        <span class="text-warning fw-bold">{{ number_format($rd['qty'], 2) }} {{ $unit }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-muted small">- Tidak ada booking -</span>
                                        @endif
                                    </div>
                                </div>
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
                    $shortage = $data['total_gross_req'] - $data['pab'];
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
