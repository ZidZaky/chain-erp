@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-primary text-white"
                style="background: linear-gradient(135deg, #2c3e50, #3498db);">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Selamat Datang kembali, {{ auth()->user()->name }}! 👋</h4>
                        <p class="mb-0 text-light">Kamu login sebagai <strong>{{ auth()->user()->role }}</strong>.
                            @if (auth()->user()->role == 'Admin')
                                Selamat Datang Admin Aplikasi, Silahkan pilih menu yang tersedia untuk manajemen aplikasi.
                            @elseif (auth()->user()->role == 'Manager')
                                Berikut adalah ringkasan operasional, pengadaan, dan sistem hari ini.
                            @elseif(auth()->user()->role == 'Staff Gudang')
                                Berikut adalah pantauan stok dan operasional gudang hari ini.
                            @elseif(auth()->user()->role == 'Staff QC')
                                Pantau dan pastikan barang yang masuk segera diinspeksi sesuai standar kualitas.
                            @endif
                        </p>
                    </div>
                    <div class="d-none d-md-block">
                        <i class="bi bi-calendar3-week fs-1 text-white opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->role == 'Admin')
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 bg-light">
                    <div class="card-body py-2 d-flex align-items-center justify-content-between">
                        <span class="fw-bold text-dark"><i class="bi bi-shield-lock me-2"></i> Akses Cepat
                            Administrator:</span>
                        <div>
                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-dark shadow-sm me-2"><i
                                    class="bi bi-people"></i> Kelola User</a>
                            <a href="{{ route('templates.index') }}" class="btn btn-sm btn-outline-dark shadow-sm"><i
                                    class="bi bi-file-earmark-text"></i> Template Dokumen</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (auth()->user()->role != 'Admin')
        <div class="row mb-4">
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Bahan Baku (RM)</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalMaterials ?? 0 }}</h3>
                            </div>
                            <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                                <i class="bi bi-box-seam fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Barang Jadi (FG)</h6>
                                <h3 class="mb-0 fw-bold">{{ $totalFG ?? 0 }}</h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                                <i class="bi bi-check-circle fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (in_array(auth()->user()->role, ['Manager', 'Staff Gudang']))
                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">PO Aktif</h6>
                                    <h3 class="mb-0 fw-bold">{{ $activePOs ?? 0 }}</h3>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                                    <i class="bi bi-cart3 fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="card shadow-sm border-0 border-start border-4 border-danger h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Krisis Stok</h6>
                                    <h3 class="mb-0 fw-bold text-danger">{{ $lowStockCount ?? 0 }}</h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (auth()->user()->role == 'Staff QC')
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="card shadow-sm border-0 border-start border-4 border-warning h-100 bg-warning bg-opacity-10">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-dark mb-2 fw-bold">Dokumen Menunggu QC</h6>
                                    <h3 class="mb-0 fw-bold text-dark">{{ $pendingInboundCount ?? 0 }} <span class="fs-6 fw-normal">Antrean</span></h3>
                                </div>
                                <div class="bg-white shadow-sm p-3 rounded-circle text-warning">
                                    <i class="bi bi-clipboard-check fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    @if (auth()->user()->role == 'Manager')
        <div class="row mb-4">
            <div class="col-md-8 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-pie-chart-fill text-primary me-2"></i> Analisa Kegagalan Mutu (QC) Bulan Ini</h6>
                    </div>
                    <div class="card-body p-4 text-center">
                        @if(isset($qcDefectStats) && count($qcDefectStats) > 0)
                            <div style="position: relative; height:300px; width:100%; display:flex; justify-content:center;">
                                <canvas id="qcChart"></canvas>
                            </div>
                        @else
                            <div class="py-5 text-muted">
                                <i class="bi bi-shield-check fs-1 text-success mb-3 d-block"></i>
                                <h6 class="fw-bold">Kualitas Sangat Baik!</h6>
                                <p class="mb-0">Belum ada temuan barang cacat di bulan ini dari proses Inbound.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100 border-top border-4 border-warning">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-bell-fill text-warning me-2"></i> Menunggu Otorisasi Anda</h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-4">Sistem mendeteksi dokumen operasional yang memerlukan persetujuan Manager sebelum dapat diproses lebih lanjut.</p>

                        <div class="d-flex justify-content-between align-items-center p-3 mb-3 bg-light rounded border-start border-primary border-3">
                            <div>
                                <h6 class="fw-bold mb-1">Purchase Order (PO)</h6>
                                <small class="text-muted">Pengadaan Supplier</small>
                            </div>
                            <div class="text-end">
                                <h3 class="fw-bold text-primary mb-0">{{ $pendingApprovalPO ?? 0 }}</h3>
                                @if(isset($pendingApprovalPO) && $pendingApprovalPO > 0)
                                    <span class="badge bg-danger rounded-pill pulse-animation">Butuh ACC</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 mb-4 bg-light rounded border-start border-success border-3">
                            <div>
                                <h6 class="fw-bold mb-1">Stock Opname (SO)</h6>
                                <small class="text-muted">Penyesuaian Fisik</small>
                            </div>
                            <div class="text-end">
                                <h3 class="fw-bold text-success mb-0">{{ $pendingApprovalSO ?? 0 }}</h3>
                                @if(isset($pendingApprovalSO) && $pendingApprovalSO > 0)
                                    <span class="badge bg-danger rounded-pill pulse-animation">Butuh ACC</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('approval.index') }}" class="btn btn-dark w-100 fw-bold shadow-sm">
                            Buka Pusat Approval <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (auth()->user()->role == 'Staff QC')
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-truck-flatbed me-2"></i> Antrean Barang Tiba (Perlu Inspeksi)</h6>
                        <a href="{{ route('inbound.index') }}" class="btn btn-sm btn-outline-dark">Buka Modul Inbound</a>
                    </div>
                    <div class="card-body p-0">
                        @if (isset($pendingInbounds) && count($pendingInbounds) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">No. Dokumen</th>
                                            <th>Tipe Dokumen</th>
                                            <th>Tanggal Masuk</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center pe-4">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pendingInbounds as $inb)
                                            <tr>
                                                <td class="ps-4 fw-bold">{{ $inb->reference_number }}</td>
                                                <td><span class="badge bg-secondary">{{ $inb->reference_type }}</span></td>
                                                <td>{{ \Carbon\Carbon::parse($inb->received_date)->format('d M Y') }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split"></i> {{ $inb->status }}</span>
                                                </td>
                                                <td class="text-center pe-4">
                                                    <a href="{{ route('inbound.show', $inb->id) }}" class="btn btn-sm btn-primary shadow-sm">
                                                        <i class="bi bi-clipboard-check"></i> Proses QC
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center p-5 text-muted">
                                <i class="bi bi-box-seam fs-1 text-success mb-2 d-block"></i>
                                Tidak ada antrean kedatangan barang. Semua telah di-QC!
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array(auth()->user()->role, ['Manager', 'Staff Gudang']))
        {{-- ALERT PO OVERDUE --}}
        @if (isset($overduePOs) && $overduePOs->count() > 0)
            <div class="alert alert-danger shadow-sm border-danger mb-4">
                <h5 class="fw-bold"><i class="bi bi-exclamation-octagon-fill me-2"></i> Peringatan: Ada {{ $overduePOs->count() }} PO Overdue (Terlambat Tiba)!</h5>
                <ul class="mb-0">
                    @foreach ($overduePOs as $overdue)
                        <li>
                            <strong>{{ $overdue->po_number }}</strong> dari Supplier <strong>{{ $overdue->supplier->name ?? '-' }}</strong> seharusnya tiba pada <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($overdue->expected_delivery_date)->format('d M Y') }}</span>.
                            <a href="{{ route('po.show', $overdue->id) }}" class="text-danger text-decoration-underline ms-2 fw-bold">Lihat Detail</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ALERT SPK OVERDUE --}}
        @if (isset($overdueSPKs) && $overdueSPKs->count() > 0)
            <div class="alert alert-danger shadow-sm border-danger mb-4">
                <h5 class="fw-bold"><i class="bi bi-exclamation-octagon-fill me-2"></i> Peringatan: Ada {{ $overdueSPKs->count() }} SPK Produksi Overdue (Terlambat Selesai)!</h5>
                <ul class="mb-0">
                    @foreach ($overdueSPKs as $spk)
                        <li>
                            <strong>{{ $spk->wo_number }}</strong> untuk memproduksi <strong>{{ $spk->product->name ?? '-' }}</strong> seharusnya selesai pada <span class="text-danger fw-bold">{{ \Carbon\Carbon::parse($spk->end_date)->format('d M Y') }}</span>.
                            <a href="{{ route('work-orders.show', $spk->id) }}" class="text-danger text-decoration-underline ms-2 fw-bold">Lihat Detail SPK</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-7 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold text-danger"><i class="bi bi-bell-fill me-2"></i> Peringatan Stok Menipis</h6>
                        @if(auth()->user()->role !== 'Manager')
                            <a href="{{ route('po.create') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-cart-plus"></i> Buat PO</a>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        @if (isset($lowStockItems) && count($lowStockItems) > 0)
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">SKU & Material</th>
                                        <th class="text-end">Stok Tersisa</th>
                                        <th class="text-end">Min. Stok</th>
                                        <th class="pe-3 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lowStockItems as $item)
                                        <tr>
                                            <td class="ps-3">
                                                <span class="badge bg-secondary mb-1">{{ $item->sku }}</span><br>
                                                <span class="fw-bold">{{ $item->name }}</span>
                                            </td>
                                            <td class="text-end fw-bold text-danger">
                                                {{ number_format($item->stock_quantity, 2) }} {{ $item->unit->symbol ?? '' }}
                                            </td>
                                            <td class="text-end">{{ number_format($item->min_stock, 2) }}</td>
                                            <td class="pe-3 text-center"><span class="badge bg-danger rounded-pill">Kritis</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center p-5 text-muted">
                                <i class="bi bi-shield-check fs-1 text-success mb-2 d-block"></i>
                                Semua stok material dalam kondisi aman.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-calendar-check me-2"></i> Jadwal Produksi Mendatang</h6>
                        <a href="{{ route('mps.index') }}" class="btn btn-sm btn-outline-secondary">MPS <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="card-body p-0">
                        @if (isset($upcomingMPS) && count($upcomingMPS) > 0)
                            <ul class="list-group list-group-flush">
                                @foreach ($upcomingMPS as $mps)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $mps->product->name ?? 'Produk Dihapus' }}</h6>
                                            <small class="text-muted"><i class="bi bi-clock"></i> Target: {{ \Carbon\Carbon::parse($mps->target_date)->format('d M Y') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary rounded-pill mb-1">{{ $mps->qty_plan }} {{ $mps->product->unit->symbol ?? 'Unit' }}</span>
                                            <br>
                                            <span class="badge bg-light text-dark border border-secondary" style="font-size: 0.7rem;">{{ $mps->status }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center p-4 text-muted">
                                Belum ada jadwal produksi dalam waktu dekat.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-cart3 me-2"></i> Aktivitas Purchase Order (PO) Terbaru</h6>
                        <a href="{{ route('po.index') }}" class="btn btn-sm btn-primary">Lihat Semua PO</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No. PO</th>
                                        <th>Tanggal</th>
                                        <th>Supplier</th>
                                        @if (auth()->user()->role == 'Manager')
                                            <th class="text-end">Total (Rp)</th>
                                        @endif
                                        <th class="text-center">Status</th>
                                        <th class="text-center pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPOs ?? [] as $po)
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">{{ $po->po_number }}</td>
                                            <td>{{ \Carbon\Carbon::parse($po->order_date)->format('d M Y') }}</td>
                                            <td>{{ $po->supplier->name ?? '-' }}</td>
                                            @if (auth()->user()->role == 'Manager')
                                                <td class="text-end fw-bold">{{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                            @endif
                                            <td class="text-center">
                                                @php
                                                    $badgeColor = 'secondary';
                                                    if ($po->status == 'Submitted') $badgeColor = 'warning text-dark';
                                                    if ($po->status == 'Approved') $badgeColor = 'primary';
                                                    if (in_array($po->status, ['Need Revision', 'Rejected', 'Dibatalkan'])) $badgeColor = 'danger';
                                                    if ($po->status == 'Selesai') $badgeColor = 'success';
                                                    if ($po->status == 'On Delivery') $badgeColor = 'info text-dark';
                                                @endphp
                                                <span class="badge bg-{{ $badgeColor }}">{{ $po->status }}</span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="{{ route('po.show', $po->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ auth()->user()->role == 'Manager' ? '6' : '5' }}" class="text-center py-4 text-muted">
                                                Belum ada transaksi pengadaan / PO.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-tools me-2"></i> Aktivitas Produksi (SPK) Terbaru</h6>
                        <a href="{{ route('work-orders.index') }}" class="btn btn-sm btn-primary">Lihat Semua SPK</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No. SPK</th>
                                        <th>Produk Target</th>
                                        <th>Target Selesai</th>
                                        <th class="text-center">Progres Produksi</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentSPKs ?? [] as $spk)
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">{{ $spk->wo_number }}</td>
                                            <td>
                                                <span class="fw-bold">{{ $spk->product->name ?? '-' }}</span><br>
                                                <small class="text-muted">Target: {{ $spk->qty_target }} {{ $spk->product->unit->symbol ?? 'Unit' }}</small>
                                            </td>
                                            <td>{{ $spk->end_date ? \Carbon\Carbon::parse($spk->end_date)->format('d M Y') : '-' }}</td>
                                            <td class="text-center">
                                                @php
                                                    $progressPercent = $spk->qty_target > 0 ? ($spk->qty_completed / $spk->qty_target) * 100 : 0;
                                                    $progressPercent = min(100, round($progressPercent));
                                                    $barColor = 'info';
                                                    if ($progressPercent == 100) $barColor = 'success';
                                                    elseif ($progressPercent > 0) $barColor = 'primary';
                                                @endphp
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar bg-{{ $barColor }}" role="progressbar"
                                                        style="width: {{ $progressPercent }}%;"
                                                        aria-valuenow="{{ $progressPercent }}" aria-valuemin="0"
                                                        aria-valuemax="100">
                                                        {{ $progressPercent }}%
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ $spk->qty_completed }} / {{ $spk->qty_target }}</small>
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $badgeColor = 'secondary';
                                                    if ($spk->status == 'Scheduled') $badgeColor = 'warning text-dark';
                                                    if ($spk->status == 'In Progress') $badgeColor = 'primary';
                                                    if ($spk->status == 'Completed') $badgeColor = 'success';
                                                    if ($spk->status == 'Cancelled') $badgeColor = 'danger';
                                                @endphp
                                                <span class="badge bg-{{ $badgeColor }}">{{ $spk->status }}</span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="{{ route('work-orders.show', $spk->id) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                Belum ada dokumen Surat Perintah Kerja (SPK) yang diterbitkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(auth()->user()->role == 'Manager' && isset($qcDefectStats) && count($qcDefectStats) > 0)
                const ctx = document.getElementById('qcChart').getContext('2d');

                const labels = @json(array_keys($qcDefectStats));
                const dataValues = @json(array_values($qcDefectStats));

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Kasus (Unit)',
                            data: dataValues,
                            backgroundColor: [
                                '#dc3545', // Merah
                                '#fd7e14', // Oranye
                                '#ffc107', // Kuning
                                '#0dcaf0', // Cyan
                                '#0d6efd', // Biru
                                '#6610f2', // Ungu
                                '#adb5bd'  // Abu-abu
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { font: { family: 'Arial', size: 12 } }
                            }
                        },
                        cutout: '60%'
                    }
                });
            @endif
        });
    </script>
    <style>
        .pulse-animation {
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
@endpush
