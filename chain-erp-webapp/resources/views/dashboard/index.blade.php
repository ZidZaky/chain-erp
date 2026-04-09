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
                            @if (in_array(auth()->user()->role, ['Admin', 'Manager']))
                                Berikut adalah ringkasan operasional dan pengadaan hari ini.
                            @elseif(auth()->user()->role == 'Staff Gudang')
                                Berikut adalah pantauan stok dan operasional gudang hari ini.
                            @elseif(auth()->user()->role == 'Staff QC')
                                Pastikan kualitas barang yang masuk di menu Inbound sesuai standar.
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

    <div class="row mb-4">
        <div class="col-md-{{ auth()->user()->role == 'Staff QC' ? '6' : '3' }} mb-3 mb-md-0">
            <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Bahan Baku (RM)</h6>
                            <h3 class="mb-0 fw-bold">{{ $totalMaterials }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-{{ auth()->user()->role == 'Staff QC' ? '6' : '3' }} mb-3 mb-md-0">
            <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Barang Jadi (FG)</h6>
                            <h3 class="mb-0 fw-bold">{{ $totalFG }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff Gudang']))
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Purchase Order Aktif</h6>
                                <h3 class="mb-0 fw-bold">{{ $activePOs }}</h3>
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
                                <h6 class="text-muted mb-2">Krisis Stok (Butuh PO)</h6>
                                <h3 class="mb-0 fw-bold text-danger">{{ $lowStockCount }}</h3>
                            </div>
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                                <i class="bi bi-exclamation-triangle fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff Gudang']))
        <div class="row mb-4">
            <div class="col-md-7 mb-3 mb-md-0">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <h6 class="mb-0 fw-bold text-danger"><i class="bi bi-bell-fill me-2"></i> Peringatan Stok Menipis
                        </h6>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        @if (count($lowStockItems) > 0)
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>SKU</th>
                                        <th>Nama Material</th>
                                        <th class="text-end">Stok Saat Ini</th>
                                        <th class="text-end">Min. Stok</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lowStockItems as $item)
                                        <tr>
                                            <td><span class="badge bg-secondary">{{ $item->sku }}</span></td>
                                            <td>{{ $item->name }}</td>
                                            <td class="text-end fw-bold text-danger">
                                                {{ number_format($item->stock_quantity, 2) }}
                                                {{ $item->unit->symbol ?? '' }}
                                            </td>
                                            <td class="text-end">{{ number_format($item->min_stock, 2) }}</td>
                                            <td><span class="badge bg-danger">Kritis</span></td>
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
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold text-primary"><i class="bi bi-calendar-check me-2"></i> Jadwal Produksi
                            Mendatang</h6>
                    </div>
                    <div class="card-body p-0">
                        @if (count($upcomingMPS) > 0)
                            <ul class="list-group list-group-flush">
                                @foreach ($upcomingMPS as $mps)
                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $mps->product->name ?? 'Produk Dihapus' }}</h6>
                                            <small class="text-muted">Target:
                                                {{ \Carbon\Carbon::parse($mps->target_date)->format('d M Y') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary rounded-pill mb-1 d-block">{{ $mps->qty_plan }}
                                                {{ $mps->product->unit->symbol ?? 'Unit' }}</span>
                                            <span class="badge bg-light text-dark border"
                                                style="font-size: 0.7rem;">{{ $mps->status }}</span>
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
                    <div class="card-footer bg-white text-center">
                        <a href="{{ route('mps.index') }}" class="text-decoration-none small">Ke Halaman MPS <i
                                class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff Gudang']))
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-cart3 me-2"></i> Aktivitas Purchase Order (PO) Terbaru</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>No. PO</th>
                                        <th>Tanggal</th>
                                        <th>Supplier</th>
                                        @if (in_array(auth()->user()->role, ['Admin', 'Manager']))
                                            <th>Total (Rp)</th>
                                        @endif
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPOs as $po)
                                        <tr>
                                            <td class="fw-bold">{{ $po->po_number }}</td>
                                            <td>{{ \Carbon\Carbon::parse($po->order_date)->format('d M Y') }}</td>
                                            <td>{{ $po->supplier->name ?? '-' }}</td>

                                            @if (in_array(auth()->user()->role, ['Admin', 'Manager']))
                                                <td>{{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                            @endif

                                            <td>
                                                @php
                                                    $badgeColor = 'secondary';
                                                    if ($po->status == 'Submitted') {
                                                        $badgeColor = 'warning text-dark';
                                                    }
                                                    if ($po->status == 'Approved') {
                                                        $badgeColor = 'primary';
                                                    }
                                                    if ($po->status == 'Rejected') {
                                                        $badgeColor = 'danger';
                                                    }
                                                    if ($po->status == 'Selesai') {
                                                        $badgeColor = 'success';
                                                    }
                                                @endphp
                                                <span class="badge bg-{{ $badgeColor }}">{{ $po->status }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('po.show', $po->id) }}"
                                                    class="btn btn-sm btn-outline-info">Detail</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ in_array(auth()->user()->role, ['Admin', 'Manager']) ? '6' : '5' }}"
                                                class="text-center py-4 text-muted">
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
    @endif
@endsection
