@extends('layouts.app')
@section('title', 'Export Laporan')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-4 no-print">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-download me-2"></i> Export Laporan Komprehensif</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Jenis Laporan</label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Pilih Laporan --</option>
                                <option value="material" {{ request('type') == 'material' ? 'selected' : '' }}>Laporan
                                    Stok & Material</option>
                                <option value="production" {{ request('type') == 'production' ? 'selected' : '' }}>Laporan
                                    Realisasi Produksi (SPK)</option>
                                <option value="purchase" {{ request('type') == 'purchase' ? 'selected' : '' }}>Laporan
                                    Pembelian (PO)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" name="from_date" class="form-control" value="{{ $fromDate }}"
                                required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" name="to_date" class="form-control" value="{{ $toDate }}" required>
                        </div>
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Tampilkan
                            </button>
                            @if (isset($results) && count($results) > 0)
                                <button type="button" onclick="window.print()" class="btn btn-danger w-100">
                                    <i class="bi bi-file-pdf"></i> Cetak PDF
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if (isset($results) && count($results) > 0)
                <div class="card shadow-sm border-0" id="printArea">
                    <div class="card-body p-4">
                        <div class="text-center mb-4 border-bottom pb-3">
                            <h3 class="fw-bold text-uppercase mb-1">LAPORAN {{ str_replace('_', ' ', $type) }}</h3>
                            <p class="text-muted mb-0">Periode: {{ \Carbon\Carbon::parse($fromDate)->format('d F Y') }} -
                                {{ \Carbon\Carbon::parse($toDate)->format('d F Y') }}</p>
                        </div>

                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark text-center">
                                @if ($type == 'material')
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Kode & Nama Material</th>
                                        <th class="text-center">Total Terpakai (Periode)</th>
                                        <th class="text-center">Sisa Stok Gudang</th>
                                        <th class="text-center">Batas Minimum</th>
                                        <th class="text-center">Status Indikator</th>
                                    </tr>
                                @elseif($type == 'production')
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>No. SPK & Jadwal</th>
                                        <th>Produk Jadi</th>
                                        <th>Target</th>
                                        <th>Realisasi (Selesai)</th>
                                        <th>Progress (%)</th>
                                        <th>Status Akhir</th>
                                    </tr>
                                @elseif($type == 'purchase')
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Tanggal & No. PO</th>
                                        <th>Supplier Tujuan</th>
                                        <th>Status Dokumen</th>
                                        <th>Pembayaran</th>
                                        <th>Total Transaksi</th>
                                    </tr>
                                @endif
                            </thead>
                            <tbody>
                                @php $grandTotalPO = 0; @endphp
                                @forelse($results as $index => $data)
                                    @if ($type == 'material')
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $data->sku }}</strong><br>
                                                <small>{{ $data->material_name }}</small>
                                            </td>
                                            <td class="text-center fw-bold text-primary">
                                                {{ number_format($data->total_used, 2) }} {{ $data->unit_symbol }}
                                            </td>
                                            <td
                                                class="text-center fw-bold {{ $data->current_stock <= $data->min_stock ? 'text-danger' : 'text-success' }}">
                                                {{ number_format($data->current_stock, 2) }} {{ $data->unit_symbol }}
                                            </td>
                                            <td class="text-center text-muted">
                                                {{ number_format($data->min_stock, 2) }} {{ $data->unit_symbol }}
                                            </td>
                                            <td class="text-center">
                                                @if ($data->current_stock <= $data->min_stock)
                                                    <span class="badge bg-danger">Kritis (Butuh PO)</span>
                                                @else
                                                    <span class="badge bg-success">Aman</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @elseif($type == 'production')
                                        @php
                                            $isOverdue =
                                                ($data->status == 'On Process' || $data->status == 'Scheduled') &&
                                                \Carbon\Carbon::now()
                                                    ->startOfDay()
                                                    ->gt(\Carbon\Carbon::parse($data->end_date));
                                            $progress =
                                                $data->qty_target > 0
                                                    ? ($data->qty_completed / $data->qty_target) * 100
                                                    : 0;
                                            if ($progress > 100) {
                                                $progress = 100;
                                            }
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $data->wo_number }}</strong><br>
                                                <small
                                                    class="text-muted">{{ \Carbon\Carbon::parse($data->start_date)->format('d/m/Y') }}
                                                    - {{ \Carbon\Carbon::parse($data->end_date)->format('d/m/Y') }}</small>
                                            </td>
                                            <td>{{ $data->product->sku ?? '' }}<br><small>{{ $data->product->name ?? '' }}</small>
                                            </td>
                                            <td class="text-center fw-bold">{{ $data->qty_target }}</td>
                                            <td class="text-center fw-bold text-primary">{{ $data->qty_completed }}</td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 15px;">
                                                    <div class="progress-bar {{ $progress == 100 ? 'bg-success' : 'bg-primary' }}"
                                                        style="width: {{ $progress }}%;">
                                                        {{ number_format($progress, 0) }}%</div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-{{ $data->status == 'Completed' ? 'success' : ($data->status == 'Canceled' ? 'danger' : 'warning text-dark') }}">{{ $data->status }}</span>
                                                @if ($isOverdue)
                                                    <span class="badge bg-danger mt-1">Overdue</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @elseif($type == 'purchase')
                                        @php
                                            $grandTotalPO += $data->total_amount;
                                        @endphp
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <strong>{{ $data->po_number }}</strong><br>
                                                <small
                                                    class="text-muted">{{ \Carbon\Carbon::parse($data->order_date)->format('d F Y') }}</small>
                                            </td>
                                            <td>{{ $data->supplier->name ?? '-' }}</td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-{{ $data->status == 'Approved' || $data->status == 'Selesai' ? 'success' : ($data->status == 'Rejected' ? 'danger' : 'secondary') }}">{{ $data->status }}</span>
                                            </td>
                                            <td class="text-center">
                                                @if ($data->payment_status == 'Hutang')
                                                    <span class="badge bg-danger"><i class="bi bi-clock-history"></i>
                                                        Hutang</span>
                                                @elseif($data->payment_status == 'Lunas')
                                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i>
                                                        Lunas</span>
                                                @else
                                                    <span class="badge bg-info text-dark"><i class="bi bi-cash"></i> Beli
                                                        Cash</span>
                                                @endif
                                            </td>
                                            <td class="text-end fw-bold">Rp
                                                {{ number_format($data->total_amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Data tidak ditemukan untuk periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            {{-- Row Tambahan Khusus untuk Laporan Purchase --}}
                            @if ($type == 'purchase' && count($results) > 0)
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="5" class="text-end fs-5">TOTAL PENGELUARAN PERIODE INI :</th>
                                        <th class="text-end fs-5 text-primary fw-bold">Rp
                                            {{ number_format($grandTotalPO, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            @elseif(request()->has('type'))
                <div class="alert alert-warning mt-4 text-center">
                    <i class="bi bi-exclamation-circle fs-4 d-block mb-2"></i>
                    Tidak ada data yang ditemukan untuk rentang tanggal tersebut.
                </div>
            @endif
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #printArea,
            #printArea * {
                visibility: visible;
            }

            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
            }

            .no-print,
            form,
            header,
            footer,
            .sidebar {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .badge {
                border: 1px solid #000;
                color: #000 !important;
                background: transparent !important;
            }

            /* Agar badge tetap terbaca saat diprint hitam putih */
        }
    </style>
@endsection
