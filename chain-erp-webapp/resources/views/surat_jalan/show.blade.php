@extends('layouts.app')
@section('title', 'Detail Dokumen Penerimaan (Surat Jalan)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Detail Dokumen Penerimaan: {{ $suratJalan->sj_number }}</h3>
            <p class="text-muted small">Informasi detail surat jalan pengiriman dan material yang diterima.</p>
        </div>
        <a href="{{ route('surat_jalan.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    @include('components.auth-messages')

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-info-circle me-2"></i> Informasi Dokumen & Pengirim</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Nomor Dokumen</span>
                            <strong class="fs-5 text-primary">{{ $suratJalan->sj_number }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Tanggal Penerimaan</span>
                            <strong class="fs-6 text-dark">{{ \Carbon\Carbon::parse($suratJalan->delivery_date)->format('d F Y') }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Nama Supir / Pengirim</span>
                            <strong class="fs-6 text-dark"><i class="bi bi-person-badge me-1"></i> {{ $suratJalan->driver_name }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Plat Nomor Kendaraan</span>
                            <strong class="fs-6 text-dark">
                                <span class="badge bg-light text-dark border px-2 py-1"><i class="bi bi-truck me-1"></i> {{ $suratJalan->license_plate }}</span>
                            </strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Status Dokumen</span>
                            <span class="badge bg-success px-3 py-2 mt-1">{{ $suratJalan->status ?? 'Received' }}</span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted d-block small text-uppercase fw-bold">Catatan</span>
                            <span class="text-muted">{{ $suratJalan->notes ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-box-seam me-2"></i> Daftar Material Diterima</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="5%">No</th>
                                    <th width="25%">Nomor PO</th>
                                    <th width="25%">Supplier</th>
                                    <th width="25%">Material</th>
                                    <th width="20%" class="text-center">Qty Diterima</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($suratJalan->details as $index => $det)
                                    <tr>
                                        <td class="ps-3">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $det->purchaseOrder->po_number ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge border border-secondary text-dark bg-light">
                                                <i class="bi bi-building"></i> {{ $det->purchaseOrder->supplier->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $det->material->name ?? '-' }}</strong>
                                            @if(!empty($det->material->sku))
                                                <br><small class="text-muted">{{ $det->material->sku }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center fw-bold text-success fs-6">
                                            {{ floatval($det->qty_received) }} {{ $det->material->unit->symbol ?? '' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data item dalam dokumen ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-camera me-2"></i> Bukti Foto Pengiriman</h5>
                </div>
                <div class="card-body text-center p-4">
                    @if(!empty($suratJalan->bukti_foto))
                        <div class="border rounded p-2 bg-light mb-3">
                            <img src="{{ asset('storage/' . $suratJalan->bukti_foto) }}" alt="Bukti Foto" class="img-fluid rounded shadow-sm" style="max-height: 350px; object-fit: contain;">
                        </div>
                        <a href="{{ asset('storage/' . $suratJalan->bukti_foto) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-arrows-fullscreen"></i> Lihat Ukuran Penuh
                        </a>
                    @else
                        <div class="py-5 text-muted">
                            <i class="bi bi-image fs-1 d-block mb-2 text-secondary"></i>
                            <p class="mb-0">Tidak ada bukti foto yang dilampirkan.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

