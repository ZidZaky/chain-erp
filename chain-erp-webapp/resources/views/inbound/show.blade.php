@extends('layouts.app')
@section('title', 'Detail QC Inbound')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Inspeksi QC & Put-away</h3>
        <p class="text-muted mb-0">
            Dokumen: <strong>{{ $inbound->reference_number }}</strong>
            (<span class="text-primary">{{ $inbound->reference_type }}</span>)
        </p>
    </div>

    <div class="d-flex gap-2">
        @if($inbound->status === 'Completed')
            <a href="{{ route('inbound.printReport', $inbound->id) }}" target="_blank" class="btn btn-danger shadow-sm">
                <i class="fas fa-file-pdf"></i> Cetak Laporan
            </a>
        @endif
        <a href="{{ route('inbound.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali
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

<!-- JIKA TIPE SURAT JALAN -->
@if($inbound->reference_type === 'Surat Jalan')

    <div class="alert alert-info mb-4">
        <i class="fas fa-info-circle me-2"></i> Surat Jalan ini membawa <strong>{{ $inbound->surat_jalan->purchaseOrders->count() }} Purchase Order (PO)</strong>. Lakukan QC per kelompok PO.
    </div>

    @foreach($inbound->surat_jalan->purchaseOrders as $po)
        <div class="card shadow-sm border-0 mb-4 border-top border-primary border-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-primary">📦 PO: {{ $po->po_number }}</h5>
                <span class="badge bg-secondary">Total: {{ $po->details->sum('qty_ordered') }} Items</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" width="30%">Nama Material</th>
                            <th class="text-center" width="15%">Target Kirim</th>
                            <th class="text-center" width="35%">Status Inspeksi</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($po->details as $detail)
                            @php
                                $qc = $inbound->qc_inspections
                                        ->where('product_id', $detail->material_id)
                                        ->where('purchase_order_id', $po->id)
                                        ->first();
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold">{{ $detail->material->name ?? '-' }}</td>
                                <td class="text-center"><span class="badge bg-dark fs-6">{{ $detail->qty_ordered }}</span></td>

                                @if($qc)
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <span class="badge bg-success"><i class="fas fa-check"></i> {{ $qc->qty_pass }} Lolos</span>
                                            @if($qc->qty_reject > 0)
                                                <span class="badge bg-danger"><i class="fas fa-times"></i> {{ $qc->qty_reject }} Cacat</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-secondary mb-1" disabled>Telah di-QC</button><br>
                                        @if($qc->qty_pass > 0)
                                            <a href="{{ route('qr.print', $detail->material_id) }}" target="_blank" class="btn btn-sm btn-dark mt-1">
                                                <i class="fas fa-qrcode"></i> Cetak QR
                                            </a>
                                        @endif
                                    </td>
                                @else
                                    <td class="text-center text-muted"><em>Belum Diperiksa</em></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#qcModal-{{ $po->id }}-{{ $detail->material_id }}">
                                            <i class="fas fa-clipboard-check"></i> Proses QC
                                        </button>
                                    </td>
                                @endif
                            </tr>

                            @if(!$qc)
                            <div class="modal fade" id="qcModal-{{ $po->id }}-{{ $detail->material_id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">Inspeksi: {{ $detail->material->name ?? '-' }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="purchase_order_id" value="{{ $po->id }}">
                                                <input type="hidden" name="product_id" value="{{ $detail->material_id }}">

                                                <div class="alert alert-warning mb-3">
                                                    Target Fisik: <strong>{{ $detail->qty_ordered }} Unit</strong> (PO: {{ $po->po_number }})
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label text-success fw-bold">Kondisi Bagus (Pass)</label>
                                                        <input type="number" name="qty_pass" class="form-control border-success" required min="0" value="{{ $detail->qty_ordered }}">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label text-danger fw-bold">Cacat / Kurang (Reject)</label>
                                                        <input type="number" name="qty_reject" class="form-control border-danger" required min="0" value="0">
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Pilih Rak Penyimpanan</label>
                                                    <select name="rak_id" class="form-select" required>
                                                        <option value="">-- Pilih Rak --</option>
                                                        @foreach($raks as $rak)
                                                            <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }} (Sisa: {{ $rak->kapasitas - $rak->total_qty }})</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Catatan QC (Opsional)</label>
                                                    <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Kemasan basah..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Hasil QC</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

<!-- JIKA TIPE WORK ORDER / SPK -->
@else
    <div class="card shadow-sm border-0 border-top border-warning border-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0 text-warning text-dark"><i class="fas fa-industry"></i> Detail Produksi: {{ $inbound->reference_number }}</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4" width="40%">Nama Produk Jadi</th>
                        <th class="text-center" width="20%">Target Produksi</th>
                        <th class="text-center" width="20%">Status</th>
                        <th class="text-center" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $qc = $inbound->qc_inspections->first();
                        $targetQty = $inbound->expected_qty ?? ($inbound->work_order->qty_target ?? 0);
                        $productId = $inbound->product_id ?? ($inbound->work_order->product_id ?? null);
                    @endphp
                    <tr>
                        <td class="ps-4 fw-bold">{{ $inbound->work_order->product->name ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-dark fs-6">{{ $targetQty }}</span></td>
                        @if($qc)
                            <td class="text-center">
                                <span class="badge bg-success">{{ $qc->qty_pass }} Lolos</span>
                                @if($qc->qty_reject > 0)
                                    <span class="badge bg-danger">{{ $qc->qty_reject }} Cacat</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-secondary mb-1" disabled>Telah di-QC</button><br>
                                @if($qc->qty_pass > 0)
                                    <a href="{{ route('qr.print', $productId) }}" target="_blank" class="btn btn-sm btn-dark mt-1">
                                        <i class="fas fa-qrcode"></i> Cetak QR
                                    </a>
                                @endif
                            </td>
                        @else
                            <td class="text-center text-muted"><em>Belum Diperiksa</em></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#qcModalWO">
                                    <i class="fas fa-clipboard-check"></i> Proses QC
                                </button>
                            </td>
                        @endif
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal QC untuk Work Order -->
    @if(!$qc)
    <div class="modal fade" id="qcModalWO" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST">
                    @csrf
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Inspeksi: {{ $inbound->work_order->product->name ?? '-' }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="product_id" value="{{ $productId }}">
                        <input type="hidden" name="purchase_order_id" value="">

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label text-success fw-bold">Kondisi Bagus</label>
                                <input type="number" name="qty_pass" class="form-control border-success" required min="0" value="{{ $targetQty }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-danger fw-bold">Cacat / Reject</label>
                                <input type="number" name="qty_reject" class="form-control border-danger" required min="0" value="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Rak Penyimpanan</label>
                            <select name="rak_id" class="form-select" required>
                                <option value="">-- Pilih Rak --</option>
                                @foreach($raks as $rak)
                                    <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan QC (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Ada goresan sedikit pada produk..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Hasil QC</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endif

@endsection
