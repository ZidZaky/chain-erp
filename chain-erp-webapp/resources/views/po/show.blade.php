@extends('layouts.app')
@section('title', 'Detail Purchase Order')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail PO: <span class="text-primary">{{ $po->po_number }}</span></h3>
        <div>
@if(auth()->user()->role === 'Manager')
    <a href="{{ route('approval.index') }}" class="btn btn-secondary shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@else
    {{-- Ganti rute di bawah ini menyesuaikan dengan modulnya (po.index atau stock_opname.index) --}}
    <a href="{{ route('po.index') }}" class="btn btn-secondary shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endif            @if (in_array($po->status, ['Approved', 'On Delivery', 'Selesai']))
                <a href="{{ route('po.print', $po->id) }}" target="_blank" class="btn btn-outline-dark">
                    <i class="bi bi-printer"></i> Cetak Dokumen
                </a>
            @endif

        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Validasi Gagal!</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">Informasi Supplier & Order</h5>
                    <p class="mb-1"><strong>Supplier:</strong> {{ $po->supplier->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Kontak:</strong> {{ $po->supplier->contact_person ?? '-' }}
                        ({{ $po->supplier->phone ?? '-' }})</p>
                    <hr>
                    <p class="mb-1"><strong>Tgl Order:</strong>
                        {{ \Carbon\Carbon::parse($po->order_date)->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Est. Tiba:</strong>
                        {{ $po->expected_delivery_date ? \Carbon\Carbon::parse($po->expected_delivery_date)->format('d F Y') : '-' }}
                    </p>
                    <p class="mb-1"><strong>Catatan:</strong> {{ $po->notes ?? '-' }}</p>
                    <hr>
                    <p class="mb-1"><strong>Dibuat Oleh:</strong> {{ $po->userRequest->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Di-Approve Oleh:</strong> {{ $po->userApproved->name ?? 'Belum ada' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">

            {{-- NOTIFIKASI JIKA ADA REVISI / DITOLAK --}}
            @if ($po->status == 'Need Revision')
                <div class="alert alert-warning shadow-sm border-warning mb-4">
                    <h5 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Menunggu Revisi!</h5>
                    <p class="mb-2">Manager telah melakukan penyesuaian kuantitas pesanan. Anda dapat menyetujui saran
                        tersebut atau mengubahnya kembali beserta alasan sebelum mengajukan ulang.</p>

                    <div class="bg-white p-2 rounded border border-warning mb-3 text-dark">
                        <strong>Catatan Manager:</strong> <br>
                        {{ $po->revision_note ?? 'Tidak ada catatan spesifik.' }}
                    </div>

                    <form action="{{ route('po.resubmit', $po->id) }}" method="POST">
                        @csrf
                        <div class="table-responsive mb-3 bg-white rounded border">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th width="40%">Material</th>
                                        <th width="30%">Saran Manager (ACC)</th>
                                        <th width="30%">Qty Pengajuan Ulang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($po->details as $detail)
                                        <tr>
                                            <td class="align-middle">{{ $detail->material->sku }} -
                                                {{ $detail->material->name }}</td>
                                            <td class="align-middle text-center text-success fw-bold">
                                                {{ $detail->qty_approved }} {{ $detail->material->unit->symbol ?? '' }}
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    {{-- Value default-nya mengambil saran manager, tapi bebas diubah --}}
                                                    <input type="number" step="0.01"
                                                        name="qty_ordered[{{ $detail->id }}]" class="form-control"
                                                        value="{{ $detail->qty_approved }}" min="0" required>
                                                    <span
                                                        class="input-group-text">{{ $detail->material->unit->symbol ?? '' }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Pesan / Alasan Balasan (Opsional)</label>
                            <textarea name="staff_note" class="form-control" rows="2"
                                placeholder="Contoh: Baik pak, tapi untuk item A saya naikkan sedikit jadi 60 karena pesanan mendadak..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-warning fw-bold"><i class="bi bi-send-check"></i> Ajukan Ulang
                            (Resubmit)</button>
                    </form>
                </div>
            @elseif ($po->status == 'Rejected')
                <div class="alert alert-danger shadow-sm">
                    <h5 class="fw-bold"><i class="bi bi-x-circle-fill me-2"></i> PO Ditolak!</h5>
                    <p class="mb-0"><strong>Alasan:</strong> {{ $po->revision_note ?? 'Tidak ada catatan.' }}</p>
                </div>
            @endif

            {{-- STATUS KEUANGAN CARD --}}
            <div class="card shadow-sm border-0 mb-3 bg-light">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Status Keuangan:
                        <span
                            class="badge bg-{{ $po->payment_status == 'Lunas' ? 'success' : ($po->payment_status == 'Hutang' ? 'danger' : 'info text-dark') }} fs-6 ms-2">
                            <i class="bi bi-wallet2"></i> {{ $po->payment_status }}
                        </span>
                    </h5>
                    @if (in_array(auth()->user()->role, ['Manager', 'Admin']))
                        <form action="{{ route('po.payment', $po->id) }}" method="POST"
                            class="d-flex align-items-center m-0">
                            @csrf
                            <select name="payment_status" class="form-select form-select-sm me-2" required>
                                <option value="Hutang" {{ $po->payment_status == 'Hutang' ? 'selected' : '' }}>Hutang
                                    (Kredit)</option>
                                <option value="Lunas" {{ $po->payment_status == 'Lunas' ? 'selected' : '' }}>Lunas (Paid)
                                </option>
                                <option value="Beli" {{ $po->payment_status == 'Beli' ? 'selected' : '' }}>Beli (Cash
                                    Langsung)</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- STATUS DOKUMEN CARD --}}
            <div class="card shadow-sm border-0 bg-light mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Status Dokumen PO:
                        @php
                            $bdg = 'secondary';
                            if ($po->status == 'Approved' || $po->status == 'Selesai') {
                                $bdg = 'success';
                            }
                            if ($po->status == 'Submitted') {
                                $bdg = 'primary';
                            }
                            if ($po->status == 'Need Revision') {
                                $bdg = 'warning text-dark';
                            }
                            if ($po->status == 'Rejected') {
                                $bdg = 'danger';
                            }
                        @endphp
                        <span class="badge bg-{{ $bdg }} fs-6 ms-2">{{ $po->status }}</span>
                    </h5>

                    @if ($po->status == 'Submitted' && in_array(auth()->user()->role, ['Manager', 'Admin']))
                        <div>
                            <form action="{{ route('po.approve', $po->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button name="action" value="approve" class="btn btn-success me-2"
                                    onclick="return confirm('Setujui semua item sesuai request?')"><i
                                        class="bi bi-check-all"></i> Setujui Semua</button>
                            </form>
                            <button type="button" class="btn btn-warning fw-bold" data-bs-toggle="modal"
                                data-bs-target="#modalEvaluasi">
                                Evaluasi (Revisi/Tolak)
                            </button>
                        </div>
                    @endif

                    @if ($po->status == 'Approved')
                        <div class="d-flex">
                            {{-- Tombol Batal Paksa --}}
                            <form action="{{ route('po.bulk_cancel') }}" method="POST" class="m-0 me-2">
                                @csrf
                                <input type="hidden" name="po_ids[]" value="{{ $po->id }}">
                                <button type="submit" class="btn btn-outline-danger fw-bold"
                                    onclick="return confirm('Yakin ingin membatalkan PO ini secara paksa?')">
                                    <i class="bi bi-x-circle"></i> Batalkan PO
                                </button>
                            </form>

                            {{-- Tombol Tandai Selesai --}}
                            <form action="{{ route('po.completed', $po->id) }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-success fw-bold shadow-sm"
                                    onclick="return confirm('Pastikan barang sudah benar-benar diterima di gudang & lolos QC.')">
                                    <i class="bi bi-box-seam"></i> Tandai Selesai (Diterima)
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>SKU</th>
                                <th>Nama Material</th>
                                <th class="text-center">Qty Request</th>
                                <th class="text-center">Qty di-ACC</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($po->details as $detail)
                                <tr>
                                    <td>{{ $detail->material->sku ?? '-' }}</td>
                                    <td>{{ $detail->material->name ?? '-' }}</td>
                                    <td class="text-center text-muted">{{ $detail->qty_ordered }}</td>
                                    <td class="text-center fw-bold text-success">
                                        @if (in_array($po->status, ['Submitted', 'Draft']))
                                            <span class="badge bg-secondary">Menunggu</span>
                                        @elseif($po->status == 'Rejected')
                                            0
                                        @else
                                            {{ $detail->qty_approved ?? $detail->qty_ordered }}
                                            {{ $detail->material->unit->symbol ?? '' }}
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($detail->price_per_unit, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">{{ number_format($detail->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="5" class="text-end fs-5">GRAND TOTAL:</th>
                                <th class="text-end fs-5 text-primary">Rp
                                    {{ number_format($po->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if ($po->status == 'Submitted' && in_array(auth()->user()->role, ['Manager', 'Admin']))
        <div class="modal fade" id="modalEvaluasi" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="{{ route('po.approve', $po->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square"></i> Evaluasi Purchase Order
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Catatan / Alasan Revisi / Penolakan <span
                                        class="text-danger">*</span></label>
                                <textarea name="revision_note" class="form-control" rows="2" required
                                    placeholder="Contoh: Tolong kurangi pesanan baja menjadi 50 saja karena budget terbatas..."></textarea>
                            </div>
                            <div class="alert alert-info">
                                Jika Anda memilih <strong>Minta Revisi</strong>, ubah angka di bawah ini (bisa dikurangi
                                atau ditambah).
                                Sistem akan menghitung ulang totalnya dan mengembalikan PO ke pembuat (Staff) untuk
                                dikonfirmasi ulang.
                            </div>
                            <table class="table table-bordered">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th>Material</th>
                                        <th>Qty Direquest</th>
                                        <th>Saran Qty Disetujui (ACC)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($po->details as $detail)
                                        <tr>
                                            <td class="align-middle">{{ $detail->material->sku }} -
                                                {{ $detail->material->name }}</td>
                                            <td class="align-middle text-center">{{ $detail->qty_ordered }}
                                                {{ $detail->material->unit->symbol ?? '' }}</td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" step="0.01"
                                                        name="qty_approved[{{ $detail->id }}]" class="form-control"
                                                        value="{{ $detail->qty_ordered }}" min="0">
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer bg-light justify-content-between">
                            <button type="submit" name="action" value="reject" class="btn btn-danger"
                                onclick="return confirm('Tolak PO ini sepenuhnya?')"><i class="bi bi-x-circle"></i> Tolak
                                PO</button>
                            <div>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="action" value="revise"
                                    class="btn btn-warning fw-bold shadow"><i class="bi bi-arrow-return-left"></i> Minta
                                    Revisi</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
