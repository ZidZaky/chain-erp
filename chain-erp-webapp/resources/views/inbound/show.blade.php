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
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="fw-bold mb-0">Daftar Barang untuk QC</h6>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 bg-white" style="background-color: #ffffff;">
                    <thead class="bg-white border-bottom">
                        <tr>
                            <th class="ps-4 bg-white text-dark">Nama Barang / Foto Standar</th>
                            <th class="text-center bg-white text-dark">Target Qty</th>
                            <th class="text-center bg-white text-dark">Lolos (Pass)</th>
                            <th class="text-center bg-white text-dark">Cacat (Reject)</th>
                            <th class="text-center bg-white text-dark">Status Item</th>
                            <th class="text-center bg-white text-dark">Pemeriksa</th>
                            <th class="text-center pe-4 bg-white text-dark">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @if ($inbound->reference_type === 'Surat Jalan')
                            @foreach ($inbound->surat_jalan->purchaseOrders as $po)
                                <tr class="bg-white">
                                    <td colspan="7" class="ps-4 text-muted bg-white border-bottom text-dark" style="font-size: 0.8rem;">
                                        <strong>PO: {{ $po->po_number }}</strong>
                                    </td>
                                </tr>

                                @foreach ($po->details as $detail)
                                    @php
                                        $qc = $inbound->qc_inspections
                                            ->filter(function($item) use ($detail, $po) {
                                                return $item->product_id == $detail->material_id && $item->purchase_order_id == $po->id;
                                            })->first();
                                        $product = $detail->material;
                                    @endphp
                                    <tr class="bg-white">
                                        <td class="ps-4 bg-white text-dark">
                                            <div class="d-flex align-items-center gap-3">
                                                @if($product && $product->qc_image_primary)
                                                    <img src="{{ asset('storage/' . $product->qc_image_primary) }}" class="rounded border shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                                @else
                                                    <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted border-secondary-subtle" style="width: 45px; height: 45px; font-size: 0.65rem;">No Image</div>
                                                @endif
                                                <div>
                                                    <span class="fw-bold d-block">{{ $product->name ?? '-' }}</span>
                                                    <small class="text-muted">SKU: {{ $product->sku ?? '-' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center bg-white text-dark">{{ $detail->qty_ordered }}</td>
                                        <td class="text-center bg-white {{ $qc && $qc->qty_pass > 0 ? 'text-success fw-bold' : 'text-dark' }}">
                                            {{ $qc ? $qc->qty_pass : '-' }}
                                        </td>
                                        <td class="text-center bg-white {{ $qc && $qc->qty_reject > 0 ? 'text-danger fw-bold' : 'text-dark' }}">
                                            {{ $qc ? $qc->qty_reject : '-' }}
                                        </td>
                                        <td class="text-center bg-white">
                                            @if ($qc)
                                                <span class="badge bg-white text-success border border-success px-2 py-1">Selesai</span>
                                            @else
                                                <span class="badge bg-light text-muted border px-2 py-1">Menunggu</span>
                                            @endif
                                        </td>
                                        <td class="text-center bg-white text-dark">{{ $qc->user->name ?? '-' }}</td>
                                        <td class="text-center pe-4 bg-white">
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
                                        <div class="modal fade" id="qcModal-{{ $po->id }}-{{ $detail->material_id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content border-0">
                                                    <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST" class="qc-inspection-form">
                                                        @csrf
                                                        <div class="modal-header bg-primary text-white border-0">
                                                            <h5 class="modal-title">Pemeriksaan & Put Away</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <input type="hidden" name="purchase_order_id" value="{{ $po->id }}">
                                                            <input type="hidden" name="product_id" value="{{ $detail->material_id }}">

                                                            <div class="mb-4">
                                                                <small class="text-muted d-block mb-1">Nama Barang</small>
                                                                <h5 class="fw-bold text-primary mb-0">{{ $product->name ?? '-' }}</h5>
                                                            </div>

                                                            @if($product->qc_image_primary || $product->qc_image_secondary)
                                                                <div class="mb-4 bg-light p-3 rounded border">
                                                                    <label class="form-label fw-bold text-primary mb-2"><i class="fas fa-image"></i> Foto Standar Good Condition</label>
                                                                    <div class="d-flex gap-3 overflow-auto">
                                                                        @if($product->qc_image_primary)
                                                                            <a href="{{ asset('storage/' . $product->qc_image_primary) }}" target="_blank">
                                                                                <img src="{{ asset('storage/' . $product->qc_image_primary) }}" class="rounded shadow-sm border" style="height: 120px; object-fit: cover;">
                                                                            </a>
                                                                        @endif
                                                                        @if($product->qc_image_secondary)
                                                                            <a href="{{ asset('storage/' . $product->qc_image_secondary) }}" target="_blank">
                                                                                <img src="{{ asset('storage/' . $product->qc_image_secondary) }}" class="rounded shadow-sm border" style="height: 120px; object-fit: cover;">
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <div class="row mb-4">
                                                                <div class="col-6">
                                                                    <label class="form-label text-success fw-bold">Qty Lolos (Pass)</label>
                                                                    <input type="number" name="qty_pass" class="form-control border-success" required min="0" value="{{ $detail->qty_ordered }}">
                                                                </div>
                                                                <div class="col-6">
                                                                    <label class="form-label text-danger fw-bold">Qty Cacat (Reject)</label>
                                                                    <input type="number" name="qty_reject" class="form-control border-danger qty-reject" required min="0" value="0">
                                                                </div>
                                                            </div>

                                                            <div class="card border-danger mb-4 defect-tally-section">
                                                                <div class="card-header bg-danger text-white py-2">
                                                                    <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;"><i class="fas fa-clipboard-list"></i> Lembar Kerja Analisa Cacat (Tally Sheet)</h6>
                                                                </div>
                                                                <div class="card-body bg-white p-3">
                                                                    <small class="d-block text-muted mb-3">Berapa unit barang yang <strong>gagal</strong> memenuhi standar kriteria di bawah ini? (Wajib diisi jika Qty Cacat > 0)</small>

                                                                    @php
                                                                        $checklists = json_decode($product->qc_checklist, true) ?? [];
                                                                    @endphp

                                                                    @forelse($checklists as $kriteria)
                                                                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                                            <span class="text-dark" style="font-size: 0.85rem;"><i class="fas fa-times-circle text-danger me-1"></i> Gagal: {{ $kriteria }}</span>
                                                                            <input type="number" name="defect_tallies[{{ $kriteria }}]" class="form-control form-control-sm border-danger w-25 defect-tally-input" min="0" value="0">
                                                                        </div>
                                                                    @empty
                                                                        <small class="text-muted d-block text-center py-2">⚠️ Belum ada kriteria standar kelulusan yang diatur untuk produk ini di Data Master.</small>
                                                                    @endforelse
                                                                </div>
                                                            </div>

                                                            <div class="mb-4">
                                                                <label class="form-label fw-bold">Pilih Rak Penyimpanan (Barang Lolos)</label>
                                                                <select name="rak_id" class="form-select" required>
                                                                    <option value="">-- Pilih Rak Tersedia --</option>
                                                                    @foreach ($raks as $rak)
                                                                        <option value="{{ $rak->id }}">
                                                                            {{ $rak->kode_rak }} - {{ $rak->nama_rak }} (Sisa: {{ $rak->kapasitas - $rak->total_qty }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="mb-2">
                                                                <label class="form-label fw-bold qc-notes-label">Catatan Tambahan (wajib diisi jika ada barang cacat)</label>
                                                                <textarea name="notes" class="form-control qc-notes" rows="2" placeholder="Tulis catatan jika ada..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light border-0">
                                                            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary px-4">Simpan Hasil QC</button>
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
                                $product = $inbound->work_order->product;
                            @endphp
                            <tr class="bg-white">
                                <td class="ps-4 bg-white text-dark">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($product && $product->qc_image_primary)
                                            <img src="{{ asset('storage/' . $product->qc_image_primary) }}" class="rounded border shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted border-secondary-subtle" style="width: 45px; height: 45px; font-size: 0.65rem;">No Image</div>
                                        @endif
                                        <div>
                                            <span class="fw-bold d-block">{{ $product->name ?? '-' }}</span>
                                            <small class="text-muted">SKU: {{ $product->sku ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center bg-white text-dark">{{ $targetQty }}</td>
                                <td class="text-center bg-white {{ $qc && $qc->qty_pass > 0 ? 'text-success fw-bold' : 'text-dark' }}">
                                    {{ $qc ? $qc->qty_pass : '-' }}
                                </td>
                                <td class="text-center bg-white {{ $qc && $qc->qty_reject > 0 ? 'text-danger fw-bold' : 'text-dark' }}">
                                    {{ $qc ? $qc->qty_reject : '-' }}
                                </td>
                                <td class="text-center bg-white">
                                    @if ($qc)
                                        <span class="badge bg-white text-success border border-success px-2 py-1">Selesai</span>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1">Menunggu</span>
                                    @endif
                                </td>
                                <td class="text-center bg-white text-dark">{{ $qc->user->name ?? '-' }}</td>
                                <td class="text-center pe-4 bg-white">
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
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0">
                                            <form action="{{ route('inbound.qc', $inbound->id) }}" method="POST" class="qc-inspection-form">
                                                @csrf
                                                <div class="modal-header bg-primary text-white border-0">
                                                    <h5 class="modal-title">Pemeriksaan & Put Away</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <input type="hidden" name="product_id" value="{{ $productId }}">
                                                    <input type="hidden" name="purchase_order_id" value="">

                                                    <div class="mb-4">
                                                        <small class="text-muted d-block mb-1">Nama Barang</small>
                                                        <h5 class="fw-bold text-primary mb-0">{{ $product->name ?? '-' }}</h5>
                                                    </div>

                                                    @if($product->qc_image_primary || $product->qc_image_secondary)
                                                        <div class="mb-4 bg-light p-3 rounded border">
                                                            <label class="form-label fw-bold text-primary mb-2"><i class="fas fa-image"></i> Foto Standar Good Condition</label>
                                                            <div class="d-flex gap-3 overflow-auto">
                                                                @if($product->qc_image_primary)
                                                                    <a href="{{ asset('storage/' . $product->qc_image_primary) }}" target="_blank">
                                                                        <img src="{{ asset('storage/' . $product->qc_image_primary) }}" class="rounded shadow-sm border" style="height: 120px; object-fit: cover;">
                                                                    </a>
                                                                @endif
                                                                @if($product->qc_image_secondary)
                                                                    <a href="{{ asset('storage/' . $product->qc_image_secondary) }}" target="_blank">
                                                                        <img src="{{ asset('storage/' . $product->qc_image_secondary) }}" class="rounded shadow-sm border" style="height: 120px; object-fit: cover;">
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="row mb-4">
                                                        <div class="col-6">
                                                            <label class="form-label text-success fw-bold">Qty Lolos (Pass)</label>
                                                            <input type="number" name="qty_pass" class="form-control border-success" required min="0" value="{{ $targetQty }}">
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label text-danger fw-bold">Qty Cacat (Reject)</label>
                                                            <input type="number" name="qty_reject" class="form-control border-danger qty-reject" required min="0" value="0">
                                                        </div>
                                                    </div>

                                                    <div class="card border-danger mb-4 defect-tally-section">
                                                        <div class="card-header bg-danger text-white py-2">
                                                            <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;"><i class="fas fa-clipboard-list"></i> Lembar Kerja Analisa Cacat (Tally Sheet)</h6>
                                                        </div>
                                                        <div class="card-body bg-white p-3">
                                                            <small class="d-block text-muted mb-3">Berapa unit barang yang <strong>gagal</strong> memenuhi standar kriteria di bawah ini? (Wajib diisi jika Qty Cacat > 0)</small>

                                                            @php
                                                                $checklists = json_decode($product->qc_checklist, true) ?? [];
                                                            @endphp

                                                            @forelse($checklists as $kriteria)
                                                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-2">
                                                                    <span class="text-dark" style="font-size: 0.85rem;"><i class="fas fa-times-circle text-danger me-1"></i> Gagal: {{ $kriteria }}</span>
                                                                    <input type="number" name="defect_tallies[{{ $kriteria }}]" class="form-control form-control-sm border-danger w-25 defect-tally-input" min="0" value="0">
                                                                </div>
                                                            @empty
                                                                <small class="text-danger fw-bold">Belum ada kriteria standar QC yang diatur untuk produk ini di Data Master.</small>
                                                            @endforelse
                                                        </div>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="form-label fw-bold">Pilih Rak Penyimpanan (Barang Lolos)</label>
                                                        <select name="rak_id" class="form-select" required>
                                                            <option value="">-- Pilih Rak Tersedia --</option>
                                                            @foreach ($raks as $rak)
                                                                <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }} (Sisa: {{ $rak->kapasitas - $rak->total_qty }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="mb-2">
                                                        <label class="form-label fw-bold qc-notes-label">Catatan Tambahan (wajib diisi jika ada barang cacat)</label>
                                                        <textarea name="notes" class="form-control qc-notes" rows="2" placeholder="Tulis catatan jika ada..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-0">
                                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary px-4">Simpan Hasil QC</button>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rejectInputs = document.querySelectorAll('.qty-reject');

            rejectInputs.forEach(rejectInput => {
                const form = rejectInput.closest('form');
                const notesInput = form.querySelector('.qc-notes');
                const notesLabel = form.querySelector('.qc-notes-label');

                rejectInput.addEventListener('input', function() {
                    const rejectVal = parseInt(this.value) || 0;
                    if (rejectVal > 0) {
                        notesInput.classList.add('border-danger');
                        if (notesLabel) notesLabel.innerHTML = 'Catatan Tambahan <span class="text-danger fw-bold">* (Wajib diisi)</span>';
                    } else {
                        notesInput.classList.remove('border-danger');
                        if (notesLabel) notesLabel.innerHTML = 'Catatan Tambahan (Opsional)';
                    }
                });
            });

            // Interseptor Tombol Simpan (Validasi Ketat Tally Sheet)
            const inspectionForms = document.querySelectorAll('.qc-inspection-form');
            inspectionForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const rejectInput = form.querySelector('.qty-reject');
                    const rejectVal = parseInt(rejectInput.value) || 0;

                    if (rejectVal > 0) {
                        const tallyInputs = form.querySelectorAll('.defect-tally-input');
                        let totalTallyFilled = 0;

                        // Hitung jumlah semua inputan cacat di Tally Sheet
                        tallyInputs.forEach(input => {
                            totalTallyFilled += parseInt(input.value) || 0;
                        });

                        // Aturan 1: Dibiarkan kosong sama sekali (0)
                        if (totalTallyFilled === 0) {
                            e.preventDefault();
                            alert('⚠️ Gagal Simpan!\n\nSistem mendeteksi terdapat ' + rejectVal + ' barang cacat. Anda WAJIB mengisi jumlah unit kerusakan pada minimal salah satu kriteria di Tally Sheet bawah sebelum menyimpan!');
                            return false;
                        }

                        // Aturan 2: Jumlah tally lebih sedikit dari fisik reject
                        if (totalTallyFilled < rejectVal) {
                            e.preventDefault();
                            alert('⚠️ Gagal Simpan!\n\nTotal rincian cacat di Tally Sheet Anda (' + totalTallyFilled + ') lebih sedikit dari jumlah fisik barang yang ditolak (' + rejectVal + ').\n\nSetiap barang yang ditolak minimal harus memiliki 1 alasan cacat. Silakan periksa kembali hitungan Anda.');
                            return false;
                        }
                    }
                });
            });
        });
    </script>
@endsection
