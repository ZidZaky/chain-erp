@extends('layouts.app')
@section('title', 'Pusat Approval Dokumen')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold"><i class="bi bi-check2-circle text-primary"></i> Pusat Approval Manajer</h2>
        <p class="text-muted">Daftar pengajuan dokumen operasional yang memerlukan otorisasi dan pengesahan Anda.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success fw-bold shadow-sm alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger fw-bold shadow-sm alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-cart3 text-primary me-2"></i> Purchase Order (PO)
                        Menunggu ACC</h5>
                    <span class="badge bg-primary px-3 py-2">{{ count($pendingPos) }} Pengajuan</span>
                </div>
                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 bg-white">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th class="ps-4">No. PO</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status Saat Ini</th>
                                    <th class="text-center">Aksi Otorisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingPos as $po)
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary">{{ $po->po_number }}</td>
                                        <td>{{ \Carbon\Carbon::parse($po->created_at)->format('d M Y H:i') }} WIB</td>
                                        <td><span class="badge bg-warning text-dark">{{ $po->status }}</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('po.show', $po->id) }}"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-eye"></i> Detail
                                                </a>

                                                <form action="{{ route('po.approve', $po->id) }}" method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menyetujui Purchase Order ini?');">
                                                    @csrf
                                                    <input type="hidden" name="action" value="approve">
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="bi bi-check-lg"></i> Approve
                                                    </button>
                                                </form>

                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#rejectModalPO{{ $po->id }}">
                                                    <i class="bi bi-x-lg"></i> Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="rejectModalPO{{ $po->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content border-0 shadow">
                                                <form action="{{ route('po.approve', $po->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="action" value="reject">
                                                    <div class="modal-header bg-danger text-white border-0">
                                                        <h5 class="modal-title">Tolak Purchase Order</h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Alasan Penolakan <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea name="revision_note" class="form-control border-danger"
                                                                rows="3"
                                                                placeholder="Contoh: Tolong revisi harga unitnya, terlalu mahal... (minimal 10 karakter)"
                                                                required minlength="10"></textarea>
                                                            <small class="text-muted d-block mt-2">Catatan ini wajib diisi agar
                                                                staf mengetahui bagian mana yang harus direvisi.</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light border-0">
                                                        <button type="button" class="btn btn-secondary px-4"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger px-4">Tolak PO</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">🎉 Tidak ada dokumen Purchase Order
                                            yang memerlukan persetujuan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-clipboard-check text-success me-2"></i> Stock Opname
                        (SO) Menunggu Konfirmasi</h5>
                    <span class="badge bg-success px-3 py-2">{{ count($pendingSos) }} Dokumen</span>
                </div>
                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 bg-white">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th class="ps-4">No. Dokumen SO</th>
                                    <th>Tanggal Opname</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi Otorisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingSos as $so)
                                    <tr>
                                        <td class="ps-4 fw-bold text-success">{{ $so->so_number ?? 'SO-00' . $so->id }}</td>
                                        <td>{{ \Carbon\Carbon::parse($so->created_at)->format('d M Y') }}</td>
                                        <td><span class="badge bg-warning text-dark">{{ $so->status }}</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('stock_opname.show', $so->id) }}"
                                                    class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-eye"></i> Cek Selisih
                                                </a>
                                                <form action="{{ route('stock_opname.approve', $so->id) }}" method="POST"
                                                    onsubmit="return confirm('Menyetujui dokumen ini akan langsung menyesuaikan kuantitas stok di rak secara permanen. Lanjutkan?');">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="bi bi-check-lg"></i> Approve
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#rejectModalSO{{ $so->id }}">
                                                    <i class="bi bi-x-lg"></i> Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="rejectModalSO{{ $so->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content border-0 shadow">
                                                <form action="{{ route('stock_opname.reject', $so->id) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header bg-danger text-white border-0">
                                                        <h5 class="modal-title">Tolak Stock Opname</h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4 text-start">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Alasan Penolakan <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea name="rejection_notes" class="form-control border-danger"
                                                                rows="3"
                                                                placeholder="Contoh: Hitung ulang rak A2, sepertinya datanya kurang tepat..."
                                                                required></textarea>
                                                            <small class="text-muted d-block mt-2">Wajib diisi agar staf gudang
                                                                tahu mengapa SO ini ditolak.</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light border-0">
                                                        <button type="button" class="btn btn-secondary px-4"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger px-4">Tolak SO</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">🎉 Tidak ada pengajuan selisih Stock
                                            Opname yang menggantung.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
