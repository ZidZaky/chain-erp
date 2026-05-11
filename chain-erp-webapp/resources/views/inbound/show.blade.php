@extends('layouts.app')
@section('title', 'Detail QC Inbound')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Detail Penerimaan: {{ $inbound->reference_number }}</h2>
        <div class="d-flex gap-2">
            @if ($inbound->status === 'Completed')
                <a href="{{ route('inbound.printReport', $inbound->id) }}" target="_blank" class="btn btn-danger shadow-sm">
                    Cetak Laporan QC
                </a>
            @endif
            <a href="{{ route('inbound.index') }}" class="btn btn-outline-secondary shadow-sm">
                Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success fw-bold shadow-sm alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger fw-bold shadow-sm alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <div class="row text-center text-md-start">
                <div class="col-md-3 border-end">
                    <small class="text-muted fw-bold d-block mb-1">Tipe Referensi</small>
                    <span class="fw-bold text-primary">{{ $inbound->reference_type }}</span>
                </div>
                <div class="col-md-3 border-end">
                    <small class="text-muted fw-bold d-block mb-1">Tanggal Kedatangan</small>
                    <span class="fw-bold">{{ \Carbon\Carbon::parse($inbound->received_date)->format('d M Y') }}</span>
                </div>
                <div class="col-md-3 border-end">
                    <small class="text-muted fw-bold d-block mb-1">Supplier / Asal</small>
                    <span class="fw-bold">
                        @if ($inbound->reference_type === 'Surat Jalan')
                            {{ $inbound->surat_jalan->purchaseOrders->first()->supplier->name ?? 'Beragam Supplier' }}
                        @else
                            Produksi Internal (Pabrik)
                        @endif
                    </span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted fw-bold d-block mb-1">Status Keseluruhan</small>
                    @if ($inbound->status === 'Completed')
                        <span class="badge bg-success px-3 py-2 border border-success">Completed</span>
                    @else
                        <span class="badge bg-warning text-dark px-3 py-2 border border-warning">Pending QC</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Barang untuk QC</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th class="ps-4">Nama Barang</th>
                            <th class="text-center">Target Qty</th>
                            <th class="text-center">Lolos (Pass)</th>
                            <th class="text-center">Cacat (Reject)</th>
                            <th class="text-center">Status Item</th>
                            <th class="text-center">Pemeriksa</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($inbound->reference_type === 'Surat Jalan')
                            @foreach ($inbound->surat_jalan->purchaseOrders as $po)
                                <tr class="bg-light">
                                    <td colspan="7" class="ps-4 text-muted" style="font-size: 0.8rem;">
                                        <strong>PO: {{ $po->po_number }}</strong>
                                    </td>
                                </tr>

                                @foreach ($po->details as $detail)
                                    @php
                                        $qc = $inbound->qc_inspections
                                            ->where('product_id', $detail->material_id)
                                            ->where('purchase_order_id', $po->id)
                                            ->first();
                                    @endphp
                                    <tr>
                                        <td class="ps-4 fw-bold">{{ $detail->material->name ?? '-' }}</td>
                                        <td class="text-center">{{ $detail->qty_ordered }}</td>
                                        <td
                                            class="text-center {{ $qc && $qc->qty_pass > 0 ? 'text-success fw-bold' : '' }}">
                                            {{ $qc ? $qc->qty_pass : '-' }}
                                        </td>
                                        <td
                                            class="text-center {{ $qc && $qc->qty_reject > 0 ? 'text-danger fw-bold' : '' }}">
                                            {{ $qc ? $qc->qty_reject : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($qc)
                                                <span
                                                    class="badge bg-white text-success border border-success px-2 py-1">Selesai</span>
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1">Menunggu</span>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $qc->user->name ?? '-' }}</td>
                                        <td class="text-center pe-4">
                                            @if ($qc)
                                                @if ($qc->qty_pass > 0)
                                                    <a href="{{ route('qr.print', $detail->material_id) }}" target="_blank"
                                                        class="btn btn-sm btn-outline-success">
                                                        Cetak QR
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            @else
                                                <button class="btn btn-sm btn-primary px-3" data-bs-toggle="modal"
                                                    data-bs-target="#qcModal-{{ $po->id }}-{{ $detail->material_id }}">
                                                    Proses QC
                                                </button>
                                            @endif
                                        </td>
                                    </tr>

                                    @if (!$qc)
                                        <div class="modal fade"
                                            id="qcModal-{{ $po->id }}-{{ $detail->material_id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content border-0">
                                                    <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-primary text-white border-0">
                                                            <h5 class="modal-title">Pemeriksaan & Put Away</h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <input type="hidden" name="purchase_order_id"
                                                                value="{{ $po->id }}">
                                                            <input type="hidden" name="product_id"
                                                                value="{{ $detail->material_id }}">

                                                            <div class="mb-4">
                                                                <small class="text-muted d-block mb-1">Nama Barang</small>
                                                                <h5 class="fw-bold text-primary mb-0">
                                                                    {{ $detail->material->name ?? '-' }}</h5>
                                                            </div>

                                                            <div class="row mb-4">
                                                                <div class="col-6">
                                                                    <label class="form-label text-success fw-bold">Qty Lolos
                                                                        (Pass)
                                                                    </label>
                                                                    <input type="number" name="qty_pass"
                                                                        class="form-control border-success" required
                                                                        min="0" value="{{ $detail->qty_ordered }}">
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label text-danger fw-bold">Qty Cacat
                                                                        (Reject)
                                                                    </label>
                                                                    <input type="number" name="qty_reject"
                                                                        class="form-control border-danger" required
                                                                        min="0" value="0">
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="form-label fw-bold">Pilih Rak Penyimpanan
                                                                    (Barang Lolos)</label>
                                                                <select name="rak_id" class="form-select" required>
                                                                    <option value="">-- Pilih Rak Tersedia --
                                                                    </option>
                                                                    @foreach ($raks as $rak)
                                                                        <option value="{{ $rak->id }}">
                                                                            {{ $rak->kode_rak }} - {{ $rak->nama_rak }}
                                                                            (Sisa: {{ $rak->kapasitas - $rak->total_qty }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="mb-2">
                                                                <label class="form-label fw-bold">Catatan QC
                                                                    (Opsional)</label>
                                                                <textarea name="notes" class="form-control" rows="3" placeholder="Tulis alasan jika ada reject..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light border-0">
                                                            <button type="button" class="btn btn-secondary px-4"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary px-4">Simpan
                                                                Hasil QC</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endforeach
                        @else
                            @php
                                $qc = $inbound->qc_inspections->first();
                                $targetQty = $inbound->expected_qty ?? ($inbound->work_order->qty_target ?? 0);
                                $productId = $inbound->product_id ?? ($inbound->work_order->product_id ?? null);
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold">{{ $inbound->work_order->product->name ?? '-' }}</td>
                                <td class="text-center">{{ $targetQty }}</td>
                                <td class="text-center {{ $qc && $qc->qty_pass > 0 ? 'text-success fw-bold' : '' }}">
                                    {{ $qc ? $qc->qty_pass : '-' }}
                                </td>
                                <td class="text-center {{ $qc && $qc->qty_reject > 0 ? 'text-danger fw-bold' : '' }}">
                                    {{ $qc ? $qc->qty_reject : '-' }}
                                </td>
                                <td class="text-center">
                                    @if ($qc)
                                        <span
                                            class="badge bg-white text-success border border-success px-2 py-1">Selesai</span>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1">Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $qc->user->name ?? '-' }}</td>
                                <td class="text-center pe-4">
                                    @if ($qc)
                                        @if ($qc->qty_pass > 0)
                                            <a href="{{ route('qr.print', $productId) }}" target="_blank"
                                                class="btn btn-sm btn-outline-success">
                                                Cetak QR
                                            </a>
                                        @else
                                            -
                                        @endif
                                    @else
                                        <button class="btn btn-sm btn-primary px-3" data-bs-toggle="modal"
                                            data-bs-target="#qcModalWO">
                                            Proses QC
                                        </button>
                                    @endif
                                </td>
                            </tr>

                            @if (!$qc)
                                <div class="modal fade" id="qcModalWO" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content border-0">
                                            <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-header bg-primary text-white border-0">
                                                    <h5 class="modal-title">Pemeriksaan & Put Away</h5>
                                                    <button type="button" class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="product_id" value="{{ $productId }}">
                                                    <input type="hidden" name="purchase_order_id" value="">

                                                    <div class="mb-4">
                                                        <small class="text-muted d-block mb-1">Nama Barang</small>
                                                        <h5 class="fw-bold text-primary mb-0">
                                                            {{ $inbound->work_order->product->name ?? '-' }}</h5>
                                                    </div>

                                                    <div class="row mb-4">
                                                        <div class="col-6">
                                                            <label class="form-label text-success fw-bold">Qty Lolos
                                                                (Pass)</label>
                                                            <input type="number" name="qty_pass"
                                                                class="form-control border-success" required
                                                                min="0" value="{{ $targetQty }}">
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label text-danger fw-bold">Qty Cacat
                                                                (Reject)</label>
                                                            <input type="number" name="qty_reject"
                                                                class="form-control border-danger" required min="0"
                                                                value="0">
                                                        </div>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="form-label fw-bold">Pilih Rak Penyimpanan</label>
                                                        <select name="rak_id" class="form-select" required>
                                                            <option value="">-- Pilih Rak Tersedia --</option>
                                                            @foreach ($raks as $rak)
                                                                <option value="{{ $rak->id }}">{{ $rak->kode_rak }}
                                                                    - {{ $rak->nama_rak }} (Sisa:
                                                                    {{ $rak->kapasitas - $rak->total_qty }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold">Catatan QC (Opsional)</label>
                                                        <textarea name="notes" class="form-control" rows="3" placeholder="Tulis alasan jika ada reject..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-0">
                                                    <button type="button" class="btn btn-secondary px-4"
                                                        data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary px-4">Simpan Hasil
                                                        QC</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
