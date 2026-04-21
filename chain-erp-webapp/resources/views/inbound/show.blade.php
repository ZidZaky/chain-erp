@extends('layouts.app')
@section('title', 'Detail Inbound & QC')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div><strong>Gagal:</strong> {{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Detail Penerimaan: {{ $inbound->reference_number }}</h3>

        <div class="d-flex gap-2">
            {{-- Tombol Cetak Laporan QC --}}
            @if($inbound->qc_inspections->count() > 0)
                <a href="{{ route('inbound.report', $inbound->id) }}" target="_blank" class="btn btn-danger shadow-sm">
                    <i class="fas fa-file-pdf"></i> Cetak Laporan QC
                </a>
            @endif

            <a href="{{ route('inbound.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <small class="text-muted d-block uppercase small fw-bold">Tipe Referensi</small>
                    <strong class="text-primary">{{ $inbound->reference_type }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block uppercase small fw-bold">Tanggal Kedatangan</small>
                    <strong>{{ \Carbon\Carbon::parse($inbound->received_date)->format('d M Y') }}</strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block uppercase small fw-bold">Supplier / Asal</small>
                    <strong>{{ $inbound->purchase_order->supplier->name ?? 'Internal Production' }}</strong>
                </div>
                <div class="col-md-3 text-end">
                    <small class="text-muted d-block small fw-bold">Status Keseluruhan</small>
                    <span
                        class="badge {{ $inbound->status == 'Pending QC' ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2">
                        {{ $inbound->status }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold py-3 border-bottom">Daftar Barang untuk QC</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted">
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
                    @php
                        $items = [];
                        if ($inbound->reference_type === 'Purchase Order') {
                            foreach ($inbound->purchase_order->details as $d) {
                                $items[] = [
                                    'id' => $d->material_id,
                                    'name' => $d->material->name,
                                    'qty' => $d->qty_ordered
                                ];
                            }
                        } else {
                            $items[] = [
                                'id' => $inbound->work_order->product_id,
                                'name' => $inbound->work_order->product->name,
                                'qty' => $inbound->work_order->qty_target
                            ];
                        }
                    @endphp

                    @foreach ($items as $item)
                        @php
                            $inspection = $inbound->qc_inspections->where('product_id', $item['id'])->first();
                        @endphp
                        <tr class="{{ $inspection ? 'bg-light text-muted' : '' }}">
                            <td class="ps-4">
                                <span class="fw-bold">{{ $item['name'] }}</span>
                            </td>
                            <td class="text-center">{{ number_format($item['qty'], 0) }}</td>
                            <td class="text-center text-success fw-bold">
                                {{ $inspection ? number_format($inspection->qty_pass, 0) : '-' }}
                            </td>
                            <td class="text-center text-danger fw-bold">
                                {{ $inspection ? number_format($inspection->qty_reject, 0) : '-' }}
                            </td>
                            <td class="text-center">
                                @if ($inspection)
                                    <span class="badge bg-success-soft text-success border border-success">
                                        <i class="fas fa-check-circle"></i> Selesai
                                    </span>
                                @else
                                    <span class="badge bg-secondary-soft text-secondary border">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $inspection->user->name ?? '-' }}</td>
                            <td class="text-center pe-4">
                                @if (!$inspection)
                                    <button class="btn btn-sm btn-primary px-3 shadow-sm"
                                        onclick="openModalQC('{{ $item['id'] }}', '{{ $item['name'] }}', '{{ $item['qty'] }}')">
                                        Proses QC
                                    </button>
                                @else
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('qr.print', $item['id']) }}" target="_blank"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-qrcode"></i> Cetak QR
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="qcModal" class="modal fade" tabindex="-1" style="display: none; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg border-0">
                <form action="{{ route('inbound.process-qc', $inbound->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" id="modal_product_id">

                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title font-bold">Pemeriksaan & Put Away</h5>
                        <button type="button" class="btn-close btn-close-white" onclick="closeModalQC()"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="small text-muted d-block mb-1">Nama Barang</label>
                            <h5 id="modal_product_name" class="fw-bold text-primary"></h5>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Qty Lolos (Pass)</label>
                                <input type="number" name="qty_pass" id="modal_qty_pass" class="form-control" required
                                    min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-danger small">Qty Cacat (Reject)</label>
                                <input type="number" name="qty_reject" class="form-control border-danger" value="0" min="0">
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-bold small">Pilih Rak Penyimpanan (Barang Lolos)</label>
                            <select name="rak_id" class="form-select shadow-sm" required>
                                <option value="">-- Pilih Rak Tersedia --</option>
                                @foreach ($raks as $rak)
                                    <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }} (Sisa:
                                        {{ $rak->sisa_kapasitas }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mt-3">
                            <label class="form-label fw-bold text-muted small">Catatan QC (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="2"
                                placeholder="Tulis alasan jika ada reject..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary" onclick="closeModalQC()">Batal</button>
                        <button type="submit" class="btn btn-primary px-4 shadow">Simpan Hasil QC</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModalQC(id, name, qty) {
            document.getElementById('modal_product_id').value = id;
            document.getElementById('modal_product_name').innerText = name;
            document.getElementById('modal_qty_pass').value = qty;

            let modal = document.getElementById('qcModal');
            modal.style.display = 'block';
            modal.classList.add('show');
        }

        function closeModalQC() {
            let modal = document.getElementById('qcModal');
            modal.style.display = 'none';
            modal.classList.remove('show');
        }

        // Menutup modal saat klik di luar area modal
        window.onclick = function (event) {
            let modal = document.getElementById('qcModal');
            if (event.target == modal) {
                closeModalQC();
            }
        }
    </script>

    <style>
        .bg-success-soft {
            background-color: #e6f4ea;
        }

        .bg-secondary-soft {
            background-color: #f8f9fa;
        }

        .font-bold {
            font-weight: 700;
        }
    </style>
@endsection
