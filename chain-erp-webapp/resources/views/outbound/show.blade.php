@extends('layouts.app')
@section('title', 'Detail Outbound & Picking')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark">Proses Outbound: {{ $outbound->outbound_number }}</h3>
    <div class="d-flex gap-2">
        {{-- Tombol Cetak Surat Jalan (Hanya muncul jika sudah Shipped) --}}
        @if($outbound->status == 'Shipped')
            <a href="{{ route('outbound.print', $outbound->id) }}" target="_blank" class="btn btn-danger shadow-sm">
                <i class="fas fa-print"></i> Cetak Surat Jalan
            </a>
        @endif

        <a href="{{ route('outbound.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 mb-4 border-start border-primary border-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <span class="text-muted d-block small">Penerima:</span>
                <strong class="fs-5">{{ $outbound->recipient_name }}</strong>
            </div>
            <div class="col-md-4">
                <span class="text-muted d-block small">Alamat Pengiriman:</span>
                <strong>{{ $outbound->shipping_address }}</strong>
            </div>
            <div class="col-md-3">
                <span class="text-muted d-block small">Tanggal & Driver:</span>
                <strong>{{ \Carbon\Carbon::parse($outbound->shipping_date)->format('d M Y') }}</strong><br>
                <small class="badge bg-light text-dark border">{{ $outbound->driver_name ?? 'Tanpa Driver' }}</small>
            </div>
            <div class="col-md-2 text-end">
                <span class="text-muted d-block small">Status Saat Ini:</span>
                @php
                    $badgeClass = [
                        'Pending' => 'bg-warning text-dark',
                        'Picking' => 'bg-info text-white',
                        'Packing' => 'bg-primary text-white',
                        'Shipped' => 'bg-success text-white',
                    ][$outbound->status] ?? 'bg-secondary';
                @endphp
                <span class="badge {{ $badgeClass }} px-3 py-2">{{ $outbound->status }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-boxes me-2"></i> Item yang Harus Diambil</h5>
    </div>
    <div class="card-body p-0">
        @if($outbound->status == 'Pending' || $outbound->status == 'Picking')
            {{-- Form Picking Interaktif --}}
            <form action="{{ route('outbound.confirm-picking', $outbound->id) }}" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Produk / SKU</th>
                                <th>Lokasi Rak (Tersedia)</th>
                                <th class="text-center">Permintaan</th>
                                <th class="text-center" style="width: 150px;">Diambil (Aktual)</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($outbound->details as $item)
                                <tr id="row-{{ $item->id }}">
                                    <td class="ps-4">
                                        <strong>{{ $item->product->sku }}</strong><br>
                                        <small class="text-muted">{{ $item->product->name }}</small>
                                    </td>
                                    <td>
                                        @foreach($item->product->stok_rak as $stok)
                                            <span class="badge bg-secondary mb-1">
                                                {{ $stok->rak->nama_rak }} (Stok: {{ $stok->qty }})
                                            </span><br>
                                        @endforeach
                                    </td>
                                    <td class="text-center fw-bold text-primary fs-5">{{ $item->qty_requested }}</td>
                                    <td class="text-center">
                                        <input type="number" name="picked_qty[{{ $item->id }}]" id="input-{{ $item->id }}"
                                               class="form-control text-center fw-bold border-primary"
                                               value="{{ $item->qty_requested }}" min="0" max="{{ $item->qty_requested }}">
                                    </td>
                                    <td class="text-center pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="toggleLock({{ $item->id }})" id="btn-{{ $item->id }}">
                                            <i class="fas fa-check"></i> Konfirmasi
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-light text-end py-3">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">
                        <i class="fas fa-box-open"></i> Selesaikan Picking & Siapkan Packing
                    </button>
                </div>
            </form>
        @else
            {{-- Tampilan Read-Only (Packing / Shipped) --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Produk / SKU</th>
                            <th class="text-center">Permintaan</th>
                            <th class="text-center">Berhasil Diambil</th>
                            <th class="text-center pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($outbound->details as $item)
                            <tr>
                                <td class="ps-4">
                                    <strong>{{ $item->product->sku }}</strong><br>
                                    <small class="text-muted">{{ $item->product->name }}</small>
                                </td>
                                <td class="text-center">{{ $item->qty_requested }}</td>
                                <td class="text-center fw-bold text-success">{{ $item->qty_picked }}</td>
                                <td class="text-center pe-4">
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Picked</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($outbound->status == 'Packing')
                <div class="card-footer bg-light text-end py-3">
                    <form action="{{ route('outbound.confirm-shipping', $outbound->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success px-4 shadow-sm" onclick="return confirm('Konfirmasi pengiriman? Stok di rak akan otomatis terpotong.')">
                            <i class="fas fa-truck"></i> Konfirmasi Pengiriman (Potong Stok)
                        </button>
                    </form>
                </div>
            @endif
        @endif
    </div>
</div>

@push('scripts')
<script>

    function toggleLock(id) {
        const row = document.getElementById('row-' + id);
        const input = document.getElementById('input-' + id);
        const btn = document.getElementById('btn-' + id);

        if (input.readOnly) {
            input.readOnly = false;
            row.classList.remove('table-success');
            btn.classList.replace('btn-success', 'btn-outline-success');
            btn.innerHTML = '<i class="fas fa-check"></i> Konfirmasi';
        } else {
            input.readOnly = true;
            row.classList.add('table-success');
            btn.classList.replace('btn-outline-success', 'btn-success');
            btn.innerHTML = '<i class="fas fa-lock"></i> Terkunci';
        }
    }
    
</script>
@endpush
@endsection
