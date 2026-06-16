@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Dokumen Penerimaan (Inbound Manifest)</h3>
        <a href="{{ route('surat_jalan.create') }}" class="btn btn-primary">+ Buat Dokumen Penerimaan</a>
    </div>
    @include('components.auth-messages')

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table class="table table-hover w-100 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Dokumen Penerimaan</th>
                        <th>Supplier Pengirim</th>
                        <th>Supir & Kendaraan</th>
                        <th>Jumlah PO</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suratJalans as $sj)
                        <tr>
                            <td class="fw-bold text-primary">{{ $sj->sj_number }}</td>
                            <td>
                                @php
                                    $suppliers = $sj->details->pluck('purchaseOrder.supplier.name')->filter()->unique();
                                @endphp
                                @foreach ($suppliers as $sup)
                                    <span class="badge border border-secondary text-dark bg-light mb-1">
                                        <i class="bi bi-geo-alt"></i> {{ $sup }}
                                    </span><br>
                                @endforeach
                            </td>
                            <td>{{ $sj->driver_name }} <br><small class="text-muted">{{ $sj->license_plate }}</small></td>
                            <td>
                                @php
                                    $poCount = $sj->details->pluck('purchase_order_id')->unique()->count();
                                @endphp
                                <span class="badge bg-primary">{{ $poCount }} PO</span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                    data-bs-target="#sjModal{{ $sj->id }}">
                                    Lihat Detail Item
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Posisikan MODAL di luar Tabel -->
    @foreach ($suratJalans as $sj)
        <div class="modal fade" id="sjModal{{ $sj->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text me-2"></i> Detail Penerimaan:
                            {{ $sj->sj_number }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="mb-1 text-muted small text-uppercase fw-bold">Nomor Dokumen</p>
                                <p class="fw-bold fs-5 text-dark mb-3">{{ $sj->sj_number }}</p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Tanggal Penerimaan</p>
                                <p class="fw-bold text-dark mb-3">
                                    {{ \Carbon\Carbon::parse($sj->delivery_date)->format('d F Y') }}</p>
                            </div>
                            <div class="col-md-6 border-start">
                                <p class="mb-1 text-muted small text-uppercase fw-bold">Nama Supir / Pengirim</p>
                                <p class="fw-bold text-dark mb-3"><i class="bi bi-person-badge me-1"></i>
                                    {{ $sj->driver_name }}</p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Plat Nomor Kendaraan</p>
                                <p class="fw-bold text-dark mb-3"><i class="bi bi-car-front me-1"></i> <span
                                        class="border border-dark px-2 py-1 rounded">{{ $sj->license_plate }}</span></p>
                            </div>
                        </div>

                        <hr class="text-muted">
                        <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-box-seam me-1"></i> Daftar Barang yang Diterima</h6>

                        <!-- Tabel Detail Item Diterima -->
                        <div class="table-responsive border rounded shadow-sm">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Nomor PO</th>
                                        <th>Nama Barang (Material)</th>
                                        <th class="text-center">Qty Diterima</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sj->details as $det)
                                        <tr>
                                            <td class="ps-3 fw-bold text-primary">{{ $det->purchaseOrder->po_number }}</td>
                                            <td>{{ $det->material->name ?? '-' }}</td>
                                            <td class="text-center fw-bold text-success">
                                                {{ floatval($det->qty_received) }} {{ $det->material->unit->symbol ?? '' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Tidak ada data item.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection