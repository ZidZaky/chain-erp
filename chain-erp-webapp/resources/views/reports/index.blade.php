@extends('layouts.app')
@section('title', 'Export Laporan')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-download me-2"></i> Export Laporan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Jenis Laporan</label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Pilih Laporan --</option>
                                <option value="material" {{ request('type') == 'material' ? 'selected' : '' }}>Laporan
                                    Penggunaan Material</option>
                                <option value="production" {{ request('type') == 'production' ? 'selected' : '' }}>Laporan
                                    Realisasi Produksi</option>
                                <option value="purchase" {{ request('type') == 'purchase' ? 'selected' : '' }}>Laporan
                                    Pembelian (PO)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}"
                                required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}"
                                required>
                        </div>
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Filter
                            </button>
                            @if ($results)
                                <button type="button" onclick="window.print()" class="btn btn-danger w-100">
                                    <i class="bi bi-file-pdf"></i> PDF
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            @if ($results)
                <div class="card shadow-sm border-0" id="printArea">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold text-uppercase">Laporan {{ $type }}</h4>
                            <p>Periode: {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} -
                                {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}</p>
                        </div>

                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                @if ($type == 'material')
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Material</th>
                                        <th class="text-center">Total Digunakan (Periode Ini)</th>
                                        <th class="text-center">Sisa Stok Gudang (Saat Ini)</th>
                                        <th>Status Konsumsi</th>
                                    </tr>
                                @elseif($type == 'production')
                                    <tr>
                                        <th>No</th>
                                        <th>Selesai Pada</th>
                                        <th>Produk</th>
                                        <th>Qty Realisasi</th>
                                        <th>Status</th>
                                    </tr>
                                @elseif($type == 'purchase')
                                    <tr>
                                        <th>No</th>
                                        <th>Tgl PO</th>
                                        <th>Nomor PO</th>
                                        <th>Supplier</th>
                                        <th>Total (Rp)</th>
                                    </tr>
                                @endif
                            </thead>
                            <tbody>
                                @forelse($results as $index => $data)
                                    @if ($type == 'material')
                                        {{-- DATA MATERIAL SEKARANG SUDAH DIRANGKUM, TIDAK PERLU FOREACH BOM LAGI --}}
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="fw-bold">{{ $data->material_name }}</td>
                                            <td class="text-center text-danger fw-bold">
                                                {{ number_format($data->total_used, 2) }} {{ $data->unit_symbol }}
                                            </td>
                                            <td class="text-center">
                                                {{ number_format($data->current_stock, 2) }} {{ $data->unit_symbol }}
                                            </td>
                                            <td>
                                                @if ($data->total_used > $data->current_stock)
                                                    <span class="badge bg-danger">Kritis (Boros)</span>
                                                @else
                                                    <span class="badge bg-info">Normal</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @elseif($type == 'production')
                                        {{-- Bagian production tetap sama --}}
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data->updated_at->format('d/m/Y') }}</td>
                                            <td>{{ $data->product->name }}</td>
                                            <td>{{ $data->qty_target }} {{ $data->product->unit->symbol }}</td>
                                            <td><span class="badge bg-success">{{ $data->status }}</span></td>
                                        </tr>
                                    @elseif($type == 'purchase')
                                        {{-- Bagian purchase tetap sama --}}
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($data->order_date)->format('d/m/Y') }}</td>
                                            <td>{{ $data->po_number }}</td>
                                            <td>{{ $data->supplier->name ?? '-' }}</td>
                                            <td>Rp {{ number_format($data->total_amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Data tidak ditemukan untuk periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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

            .btn,
            form,
            .sidebar,
            header {
                display: none !important;
            }
        }
    </style>
@endsection
