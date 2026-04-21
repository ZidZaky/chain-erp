@extends('layouts.app')
@section('title', 'Detail Lokasi Rak')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Rak: {{ $rak->kode_rak }}</h3>
        <a href="{{ route('rak.index') }}" class="btn btn-secondary">
            < Kembali ke Daftar Rak</a>
    </div>

    <div class="card shadow-sm border-0 mb-4 border-start border-primary border-4">
        <div class="card-body p-4">
            <h5 class="card-title border-bottom pb-2 mb-3">Informasi Rak</h5>
            <div class="row">
                <div class="col-md-3 mb-2">
                    <span class="text-muted d-block">Nama Rak</span>
                    <strong>{{ $rak->nama_rak }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <span class="text-muted d-block">Lokasi / Zona</span>
                    <strong>{{ $rak->lokasi }}</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <span class="text-muted d-block">Kapasitas Maksimal</span>
                    <strong>{{ $rak->kapasitas }} Pallet/Unit</strong>
                </div>
                <div class="col-md-3 mb-2">
                    <span class="text-muted d-block">Status</span>
                    @if($rak->status == 'Tersedia')
                        <span class="badge bg-success">Tersedia</span>
                    @elseif($rak->status == 'Penuh')
                        <span class="badge bg-danger">Penuh</span>
                    @else
                        <span class="badge bg-warning text-dark">{{ $rak->status }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h5 class="card-title border-bottom pb-2 mb-3">Daftar Barang di Dalam Rak</h5>

            @if($rak->stok_rak->isEmpty())
                <div class="alert alert-info text-center">
                    Belum ada barang yang disimpan di rak ini.
                </div>
            @else
                <div class="table-responsive">
                    <table id="detailRakTable" class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Tipe</th>
                                <th>Jumlah (Qty)</th>
                                <th>Satuan</th>
                                <th>Aksi QR</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rak->stok_rak as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="fw-bold">{{ $item->product->sku }}</span></td>
                                    <td>{{ $item->product->name }}</td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $item->product->type == 'Raw Material' ? 'secondary' : 'success' }}">
                                            {{ $item->product->type }}
                                        </span>
                                    </td>
                                    <td class="fw-bold text-primary">{{ $item->qty }}</td>
                                    <td>{{ $item->product->unit->name ?? '-' }}</td>

                                    <td>
                                        @if($item->product->qr_token)
                                            <a href="{{ route('qr.print', $item->product->id) }}" target="_blank"
                                                class="btn btn-sm btn-info text-white">
                                                <i class="fas fa-qrcode"></i> Cetak QR
                                            </a>
                                        @else
                                            <span class="badge bg-light text-danger border border-danger small p-1">
                                                <i class="fas fa-exclamation-circle"></i> Belum QC/Token Kosong
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#detailRakTable').DataTable();
            });
        </script>
    @endpush
@endsection
