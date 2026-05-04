@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Surat Jalan (Manifest Pengiriman)</h3>
        <a href="{{ route('surat_jalan.create') }}" class="btn btn-primary">+ Buat Surat Jalan Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success fw-bold">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger fw-bold">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table class="table table-hover w-100 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No. Surat Jalan</th>
                        <th>Rute Supplier (Tujuan)</th>
                        <th>Supir & Kendaraan</th>
                        <th>Jumlah PO</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suratJalans as $sj)
                        <tr>
                            <td class="fw-bold">{{ $sj->sj_number }}</td>
                            <td>
                                <!-- Ekstrak nama supplier unik dari PO -->
                                @php
                                    $suppliers = $sj->purchaseOrders->pluck('supplier.name')->unique();
                                @endphp
                                @foreach ($suppliers as $sup)
                                    <span class="badge border border-secondary text-dark bg-light mb-1">
                                        <i class="bi bi-geo-alt"></i> {{ $sup }}
                                    </span><br>
                                @endforeach
                            </td>
                            <td>{{ $sj->driver_name }} <br><small class="text-muted">{{ $sj->license_plate }}</small></td>
                            <td><span class="badge bg-primary">{{ $sj->purchaseOrders->count() }} PO</span></td>
                            <td>
                                @php
                                    $badgeColor = 'success'; // Default untuk 'Received'
                                    if ($sj->status == 'On Delivery') {
                                        $badgeColor = 'warning text-dark';
                                    } elseif ($sj->status == 'Dibatalkan') {
                                        $badgeColor = 'danger';
                                    }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">
                                    {{ $sj->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                    data-bs-target="#sjModal{{ $sj->id }}">
                                    Lihat Isi
                                </button>

                                @if ($sj->status == 'On Delivery')
                                    <!-- Tombol Selesaikan -->
                                    <form action="{{ route('surat_jalan.complete', $sj->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Tandai Surat Jalan ini selesai dan terima barang?')">
                                            Selesai
                                        </button>
                                    </form>

                                    <!-- Tombol Batalkan -->
                                    <form action="{{ route('surat_jalan.cancel', $sj->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Batalkan pengiriman? Surat Jalan akan dihapus dan PO akan dikembalikan ke daftar tunggu.')">
                                            Batal
                                        </button>
                                    </form>
                                @endif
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
                        <h5 class="modal-title fw-bold"><i class="bi bi-truck me-2"></i> Detail Manifest:
                            {{ $sj->sj_number }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">

                        <!-- Informasi Detail Surat Jalan -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="mb-1 text-muted small text-uppercase fw-bold">Nomor Surat Jalan</p>
                                <p class="fw-bold fs-5 text-dark mb-3">{{ $sj->sj_number }}</p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Tanggal Pengiriman</p>
                                <p class="fw-bold text-dark mb-3">
                                    {{ \Carbon\Carbon::parse($sj->delivery_date)->format('d F Y') }}</p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Status Manifest</p>
                                <p class="mb-0">
                                    <span
                                        class="badge px-3 py-2 bg-{{ $sj->status == 'On Delivery' ? 'warning text-dark' : ($sj->status == 'Dibatalkan' ? 'danger' : 'success') }}">
                                        {{ $sj->status }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6 border-start">
                                <p class="mb-1 text-muted small text-uppercase fw-bold">Nama Supir</p>
                                <p class="fw-bold text-dark mb-3"><i class="bi bi-person-badge me-1"></i>
                                    {{ $sj->driver_name }}</p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Plat Nomor Kendaraan</p>
                                <p class="fw-bold text-dark mb-3"><i class="bi bi-car-front me-1"></i> <span
                                        class="border border-dark px-2 py-1 rounded">{{ $sj->license_plate }}</span></p>

                                <p class="mb-1 text-muted small text-uppercase fw-bold">Catatan Tambahan</p>
                                <p class="fw-bold text-dark mb-0">{{ $sj->notes ?? '-' }}</p>
                            </div>
                        </div>

                        <hr class="text-muted">

                        <h6 class="fw-bold mb-3 text-dark"><i class="bi bi-box-seam me-1"></i> Daftar Purchase Order (PO)
                            yang Dibawa</h6>

                        <!-- Tabel Detail PO -->
                        <div class="table-responsive border rounded shadow-sm">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Nomor PO</th>
                                        <th>Supplier Tujuan</th>
                                        <th class="text-center">Total Item</th>
                                        <th class="text-center">Status PO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sj->purchaseOrders as $po)
                                        <tr>
                                            <td class="ps-3 fw-bold text-primary">{{ $po->po_number }}</td>
                                            <td>
                                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                                {{ $po->supplier->name ?? '-' }}
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-info text-dark">{{ $po->details ? $po->details->count() : 0 }}
                                                    Item Material</span>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge border border-secondary text-secondary bg-light">{{ $po->status }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Tidak ada PO yang terikat pada
                                                manifest ini.</td>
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
