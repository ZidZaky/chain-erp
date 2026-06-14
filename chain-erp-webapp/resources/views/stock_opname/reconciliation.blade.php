@extends('layouts.app')
@section('title', 'Rekonsiliasi & Approval SO')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Laporan Rekonsiliasi Stok</h3>
            <p class="text-muted small">Membandingkan Data Sistem vs Temuan Fisik</p>
        </div>
        <div class="d-flex gap-2">
            @if($so->status === 'Need Approval')
                <form action="{{ route('stock_opname.approve', $so->id) }}" method="POST" class="d-inline">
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
            @if(in_array($so->status, ['Completed', 'Rejected']))
                <a href="{{ route('stock_opname.pdf', $so->id) }}" target="_blank" class="btn btn-danger shadow-sm">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
            @endif
            @if(auth()->user()->role === 'Manager')
                <a href="{{ route('approval.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            @else
                {{-- Ganti rute di bawah ini menyesuaikan dengan modulnya (po.index atau stock_opname.index) --}}
                <a href="{{ route('po.index') }}" class="btn btn-secondary shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            @endif

        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger fw-bold shadow-sm mb-4">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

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
                    <small class="text-muted">Total Selisih Minus</small>
                    <h4 class="fw-bold mb-0 text-danger">{{ $so->details->where('variance', '<', 0)->sum('variance') }} Unit
                    </h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body py-2">
                    <small class="text-muted">Total Selisih Plus</small>
                    <h4 class="fw-bold mb-0 text-success">+{{ $so->details->where('variance', '>', 0)->sum('variance') }}
                        Unit</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-muted d-block">No. Dokumen</small>
                    <strong class="text-primary fs-5">{{ $so->document_number }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Tanggal Opname</small>
                    <strong class="text-dark">{{ \Carbon\Carbon::parse($so->opname_date)->format('d M Y') }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Dibuat Oleh (Staf)</small>
                    <strong class="text-dark">{{ $so->creator->name ?? '-' }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Status Saat Ini</small>
                    @if($so->status === 'Need Approval')
                        <span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-clock"></i> Menunggu Approval</span>
                    @elseif($so->status === 'Completed')
                        <span class="badge bg-success px-3 py-2"><i class="fas fa-check-circle"></i> Selesai & Posted</span>
                    @else
                        <span class="badge bg-danger px-3 py-2"><i class="fas fa-times-circle"></i> Ditolak</span>
                    @endif
                </div>
            </div>
            @if($so->notes)
                <div class="mt-3 p-2 bg-light rounded border-start border-3 border-secondary">
                    <small class="text-muted fw-bold d-block">Catatan Staf:</small>
                    <span class="text-dark small">{{ $so->notes }}</span>
                </div>
            @endif
            @if($so->rejection_notes)
                <div class="mt-3 p-2 bg-light rounded border-start border-3 border-danger">
                    <small class="text-danger fw-bold d-block">Alasan Penolakan Manajer:</small>
                    <span class="text-dark small">{{ $so->rejection_notes }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-dark mb-0"><i class="fas fa-list text-muted me-2"></i>Rincian Selisih Fisik vs Sistem
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="40%">Item Material & Lokasi</th>
                            <th width="15%" class="text-center">Sistem</th>
                            <th width="15%" class="text-center">Fisik</th>
                            <th width="15%" class="text-center">Selisih</th>
                            <th width="10%">Keterangan Staf</th>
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
                                <td><small class="text-muted">{{ $item->notes ?? '-' }}</small></td>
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
                                dihitung ulang.
                            </p>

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
