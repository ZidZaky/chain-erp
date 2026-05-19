@extends('layouts.app')
@section('title', 'Rekonsiliasi & Approval SO')

@section('content')
    <div class="d-flex gap-2">
        @if($so->status === 'Need Approval')
            <form action="{{ route('stock_opname.approve', $so->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success shadow"
                    onclick="return confirm('Sistem akan otomatis menyesuaikan stok di rak. Lanjutkan?')">
                    <i class="fas fa-check-double"></i> Approve & Posting Stok
                </button>
            </form>

            <button type="button" class="btn btn-danger shadow" data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="fas fa-times-circle"></i> Tolak Hasil Opname
            </button>
        @endif
        <a href="{{ route('stock_opname.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body py-2">
                    <small class="text-muted">Total Item Diperiksa</small>
                    <h4 class="fw-bold mb-0">{{ $so->details->count() }} Item</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body py-2">
                    <small class="text-muted">Total Selisih (Variance)</small>
                    <h4 class="fw-bold mb-0 text-danger">{{ $so->details->sum('variance') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th rowspan="2" class="align-middle" width="5%">No</th>
                            <th rowspan="2" class="align-middle" width="30%">Produk & Lokasi</th>
                            <th colspan="3">Kuantitas (Qty)</th>
                            <th rowspan="2" class="align-middle" width="20%">Catatan Staff</th>
                        </tr>
                        <tr class="text-center">
                            <th width="15%" class="bg-secondary text-white">Sistem</th>
                            <th width="15%" class="bg-primary text-white">Fisik</th>
                            <th width="15%" class="bg-dark text-white">Selisih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($so->details as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item->product->sku }}</strong> - {{ $item->product->name }}<br>
                                    <small class="badge bg-light text-dark border">Rak: {{ $item->rak->nama_rak }}</small>
                                </td>
                                <td class="text-center fw-bold">{{ $item->system_qty }}</td>
                                <td class="text-center fw-bold text-primary">{{ $item->physical_qty }}</td>
                                <td
                                    class="text-center fw-bold {{ $item->variance < 0 ? 'text-danger' : ($item->variance > 0 ? 'text-success' : '') }}">
                                    {{ $item->variance > 0 ? '+' : '' }}{{ $item->variance }}
                                </td>
                                <td><small>{{ $item->notes ?? '-' }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @if($so->status === 'Need Approval')
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('stock_opname.reject', $so->id) }}" method="POST">
                        @csrf
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title fw-bold" id="rejectModalLabel"><i class="fas fa-exclamation-triangle"></i>
                                Konfirmasi Penolakan SO</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted small">Berikan catatan instruksi atau alasan mengapa dokumen hasil hitung fisik
                                <strong>{{ $so->document_number }}</strong> ini ditolak. Dokumen akan dikembalikan ke staf untuk
                                dihitung ulang.</p>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Alasan Penolakan / Catatan Evaluasi <span
                                        class="text-danger">*</span></label>
                                <textarea name="rejection_notes" class="form-control" rows="4" required
                                    placeholder="Contoh: Selisih terlalu ekstrem pada produk kran air, mohon hitung ulang fisik rak A-02..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger fw-bold"><i class="fas fa-paper-plane"></i> Kirim
                                Penolakan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
