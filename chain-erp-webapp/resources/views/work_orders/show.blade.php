@extends('layouts.app')
@section('title', 'Detail SPK')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail SPK: <span class="text-primary">{{ $wo->wo_number }}</span></h3>
        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">Informasi Target Produksi</h5>
                    <div class="mb-3 text-center p-3 bg-light rounded border">
                        <h4 class="fw-bold text-dark mb-0">{{ $wo->product->name }}</h4>
                        <span class="fs-5 text-primary">Target: {{ $wo->qty_target }}
                            {{ $wo->product->unit->symbol ?? '' }}</span>
                    </div>

                    <p class="mb-1"><strong>Referensi MPS:</strong> {{ $wo->mps->mps_code ?? 'Manual (Tanpa MPS)' }}</p>
                    <p class="mb-1"><strong>Kode Bill Of Materials:</strong> {{ $wo->bom->bom_code ?? '-' }}</p>
                    <hr>
                    <p class="mb-1"><strong>Tgl Mulai:</strong>
                        {{ \Carbon\Carbon::parse($wo->start_date)->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Tgl Selesai:</strong>
                        {{ \Carbon\Carbon::parse($wo->end_date)->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Instruksi:</strong> {{ $wo->notes ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 bg-light mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Status Produksi:
                        @php
                            $badgeColor = 'secondary';
                            if ($wo->status == 'Scheduled') {
                                $badgeColor = 'info text-dark';
                            }
                            if ($wo->status == 'On Process') {
                                $badgeColor = 'warning text-dark';
                            }
                            if ($wo->status == 'Completed') {
                                $badgeColor = 'success';
                            }
                            if ($wo->status == 'Canceled') {
                                $badgeColor = 'danger';
                            }
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} fs-6">{{ $wo->status }}</span>
                    </h5>

                    <div class="d-flex">
                        @if ($wo->status == 'Scheduled')
                            <form action="{{ route('work-orders.start', $wo->id) }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-primary fw-bold shadow-sm"
                                    onclick="return confirm('Mulai proses produksi? Sistem akan memotong stok bahan baku (Backflushing) secara otomatis.')">
                                    <i class="bi bi-play-circle-fill"></i> Mulai Produksi
                                </button>
                            </form>
                        @elseif ($wo->status == 'On Process')
                            <form action="{{ route('work-orders.finish', $wo->id) }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-success fw-bold shadow-sm"
                                    onclick="return confirm('Selesaikan SPK ini? Stok Barang Jadi akan otomatis bertambah di gudang.')">
                                    <i class="bi bi-check-circle-fill"></i> Tandai Selesai
                                </button>
                            </form>
                        @endif

                        @if (in_array($wo->status, ['Scheduled', 'On Process']))
                            <form action="{{ route('work-orders.cancel', $wo->id) }}" method="POST" class="m-0 ms-2">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger fw-bold shadow-sm"
                                    onclick="return confirm('Yakin ingin membatalkan SPK ini? {{ $wo->status == 'On Process' ? 'Perhatian: Bahan baku yang sudah terpotong akan dikembalikan ke gudang!' : '' }}')">
                                    <i class="bi bi-x-circle-fill"></i> Batalkan SPK
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2"></i> Rincian Kebutuhan Material Bill of Materials</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>SKU</th>
                                <th>Material / Bahan Baku</th>
                                <th class="text-end">Qty Per 1 Unit</th>
                                <th class="text-end text-warning">Total Dibutuhkan</th>
                                <th class="text-end">Stok Gudang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wo->bom->bomDetails as $detail)
                                @php
                                    $totalNeeded = $detail->quantity * $wo->qty_target;
                                    $currentStock = $detail->material->stock_quantity ?? 0;
                                    $isShortage = $currentStock < $totalNeeded;
                                @endphp
                                <tr>
                                    <td>{{ $detail->material->sku ?? '-' }}</td>
                                    <td>{{ $detail->material->name ?? '-' }}</td>
                                    <td class="text-end">{{ $detail->quantity }}
                                        {{ $detail->material->unit->symbol ?? '' }}</td>
                                    <td class="text-end fw-bold text-primary">{{ $totalNeeded }}
                                        {{ $detail->material->unit->symbol ?? '' }}</td>
                                    <td class="text-end fw-bold {{ $isShortage ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($currentStock, 2) }}
                                        @if ($isShortage)
                                            <i class="bi bi-exclamation-circle-fill ms-1" title="Stok Kurang!"></i>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($wo->status == 'Scheduled')
                    <div class="card-footer bg-light text-muted small">
                        <i class="bi bi-info-circle me-1"></i> Jika ada angka Stok Gudang yang berwarna <span
                            class="text-danger fw-bold">merah</span>, berarti stok material tidak cukup dan tombol "Mulai
                        Produksi" akan gagal dieksekusi. Buat PO terlebih dahulu.
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection
