@extends('layouts.app')
@section('title', 'Detail SPK')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail SPK: <span class="text-primary">{{ $wo->wo_number }}</span></h3>
        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- CEK APAKAH TERLAMBAT / OVERDUE --}}
    @php
        $isOverdue =
            ($wo->status == 'On Process' || $wo->status == 'Scheduled') &&
            \Carbon\Carbon::now()
                ->startOfDay()
                ->gt(\Carbon\Carbon::parse($wo->end_date));
    @endphp

    @if ($isOverdue)
        <div class="alert alert-danger shadow-sm border-danger">
            <h5 class="fw-bold mb-1"><i class="bi bi-alarm-fill me-2"></i> Peringatan Keterlambatan (Overdue)!</h5>
            <p class="mb-0">SPK ini telah melewati tenggat waktu (End Date:
                {{ \Carbon\Carbon::parse($wo->end_date)->format('d F Y') }}). Harap segera laporkan progress atau selesaikan
                produksi.</p>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">Informasi Target Produksi</h5>
                    <div class="mb-3 text-center p-3 bg-light rounded border">
                        <h4 class="fw-bold text-dark mb-0">{{ $wo->product->name }}</h4>
                        <span class="fs-5 text-primary">Target: {{ $wo->qty_target }}
                            {{ $wo->product->unit->symbol ?? '' }}</span>
                    </div>

                    {{-- PROGRESS BAR --}}
                    @php
                        $progressPercent = $wo->qty_target > 0 ? ($wo->qty_completed / $wo->qty_target) * 100 : 0;
                        if ($progressPercent > 100) {
                            $progressPercent = 100;
                        }
                    @endphp
                    <div class="mb-4">
                        <div class="d-flex justify-content-between small fw-bold mb-1">
                            <span>Progress Selesai:</span>
                            <span
                                class="{{ $wo->qty_completed >= $wo->qty_target ? 'text-success' : 'text-primary' }}">{{ $wo->qty_completed }}
                                / {{ $wo->qty_target }} Unit</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar progress-bar-striped {{ $progressPercent == 100 ? 'bg-success' : 'bg-primary progress-bar-animated' }}"
                                role="progressbar" style="width: {{ $progressPercent }}%;"
                                aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100">
                                {{ number_format($progressPercent, 1) }}%</div>
                        </div>
                    </div>

                    <p class="mb-1"><strong>Referensi MPS:</strong> {{ $wo->mps->mps_code ?? 'Manual (Tanpa MPS)' }}</p>
                    <p class="mb-1"><strong>Kode Resep:</strong> {{ $wo->bom->bom_code ?? '-' }}</p>
                    <hr>
                    <p class="mb-1"><strong>Tgl Mulai:</strong>
                        {{ \Carbon\Carbon::parse($wo->start_date)->format('d F Y') }}</p>
                    <p class="mb-1 text-{{ $isOverdue ? 'danger fw-bold' : '' }}"><strong>Tgl Selesai (Target):</strong>
                        {{ \Carbon\Carbon::parse($wo->end_date)->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Instruksi:</strong> {{ $wo->notes ?? '-' }}</p>
                    <hr>
                    <p class="mb-1 small text-muted"><i class="bi bi-play-circle"></i> Dimulai oleh:
                        <strong>{{ $wo->userStarted->name ?? '-' }}</strong></p>
                    <p class="mb-0 small text-muted"><i class="bi bi-check2-circle"></i> Diselesaikan oleh:
                        <strong>{{ $wo->userCompleted->name ?? '-' }}</strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 bg-light mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Status Produksi:
                        @php
                            $badgeColor = 'secondary';
                            if ($wo->status == 'Scheduled') {
                                $badgeColor = 'info text-dark';
                            }
                            if ($wo->status == 'On Process') {
                                $badgeColor = 'warning text-dark';
                            }
                            if ($wo->status == 'Completed') {
                                $badgeColor = 'success';
                            }
                            if ($wo->status == 'Canceled') {
                                $badgeColor = 'danger';
                            }
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} fs-6">{{ $wo->status }}</span>
                        @if ($isOverdue)
                            <span class="badge bg-danger fs-6 ms-1"><i class="bi bi-alarm"></i> Overdue</span>
                        @endif
                    </h5>

                    <div class="d-flex gap-2">
                        @if ($wo->status == 'Scheduled' || $wo->status == 'On Process')
                            <form action="{{ route('work-orders.cancel', $wo->id) }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-danger fw-bold shadow-sm"
                                    onclick="return confirm('Yakin ingin membatalkan SPK ini? Jika status On Process, bahan baku akan dikembalikan ke gudang.')">
                                    <i class="bi bi-x-circle-fill"></i> Batalkan SPK
                                </button>
                            </form>
                        @endif

                        @if ($wo->status == 'On Process')
                            <form action="{{ route('work-orders.finish', $wo->id) }}" method="POST" class="m-0">
                                @csrf
                                <button class="btn btn-success fw-bold shadow-sm"
                                    onclick="return confirm('Tutup SPK ini? Jika target belum 100%, sistem akan menganggap sisa produksi diselesaikan hari ini.')">
                                    <i class="bi bi-check-circle-fill"></i> Tutup & Selesaikan SPK
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TABEL KEBUTUHAN MATERIAL & AUTO-PO --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2"></i> Rincian Kebutuhan Material</h6>
                </div>

                @if ($wo->status == 'Scheduled')
                    <form action="{{ route('work-orders.start', $wo->id) }}" method="POST">
                        @csrf
                @endif

                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="10%">SKU</th>
                                <th width="25%">Material / Bahan Baku</th>
                                <th width="15%" class="text-end">Qty Per 1 Unit</th>
                                <th width="15%" class="text-end text-warning">Total Dibutuhkan</th>
                                <th width="10%" class="text-end">Stok Gudang</th>
                                @if ($wo->status == 'Scheduled')
                                    <th width="25%" class="ps-4">Pilih Rak (Pengambilan)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $shortageMatIds = [];
                                $shortageQtys = [];
                            @endphp
                            @foreach ($wo->bom->bomDetails as $detail)
                                @php
                                    $totalNeeded = $detail->quantity * $wo->qty_target;
                                    $currentStock = $detail->material->stock_quantity ?? 0;
                                    $isShortage = $currentStock < $totalNeeded;

                                    if ($isShortage && $wo->status == 'Scheduled') {
                                        $shortageMatIds[] = $detail->material_id;
                                        $shortageQtys[] = $totalNeeded - $currentStock;
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $detail->material->sku ?? '-' }}</td>
                                    <td>{{ $detail->material->name ?? '-' }}</td>
                                    <td class="text-end">{{ $detail->quantity }}
                                        {{ $detail->material->unit->symbol ?? '' }}</td>
                                    <td class="text-end fw-bold text-primary">{{ $totalNeeded }}
                                        {{ $detail->material->unit->symbol ?? '' }}</td>
                                    <td class="text-end fw-bold {{ $isShortage ? 'text-danger' : 'text-success' }}">
                                        {{ number_format($currentStock, 2) }}
                                        @if ($isShortage)
                                            <i class="bi bi-exclamation-circle-fill ms-1" title="Stok Kurang!"></i>
                                        @endif
                                    </td>
                                    @if ($wo->status == 'Scheduled')
                                        <td class="ps-4">
                                            @if (!$isShortage)
                                                @php
                                                    $availableRaks = $stokRaks[$detail->material_id] ?? collect();
                                                @endphp
                                                @foreach ($availableRaks as $stok)
                                                    <div class="input-group input-group-sm mb-2 shadow-sm">
                                                        <span class="input-group-text bg-light fw-bold"
                                                            style="width: 130px; font-size: 0.75rem;"
                                                            title="{{ $stok->rak->nama_rak }}">
                                                            <i class="bi bi-inboxes me-1"></i> {{ $stok->rak->kode_rak }}
                                                            ({{ $stok->qty }})
                                                        </span>
                                                        <input type="number" step="0.01" max="{{ $stok->qty }}"
                                                            name="picks[{{ $detail->material_id }}][{{ $stok->rak_id }}]"
                                                            class="form-control text-center" placeholder="Qty">
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-danger small fw-bold"><i class="bi bi-x-circle"></i> Stok
                                                    kurang, tidak bisa dipick.</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- TOMBOL SAKTI AUTO-PO JIKA ADA SHORTAGE --}}
                @if (count($shortageMatIds) > 0 && $wo->status == 'Scheduled')
                    <div
                        class="card-footer bg-danger bg-opacity-10 border-danger d-flex justify-content-between align-items-center p-3">
                        <div class="text-danger fw-bold">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> Stok material kurang! Anda tidak dapat
                            memulai produksi.
                        </div>
                        @php
                            $matQuery = implode(',', $shortageMatIds);
                            $qtyQuery = implode(',', $shortageQtys);
                        @endphp
                        <a href="{{ route('po.smart_create', ['mrp_mats' => $matQuery, 'mrp_qtys' => $qtyQuery]) }}"
                            class="btn btn-danger shadow-sm fw-bold">
                            <i class="bi bi-cart-plus me-1"></i> Generate PO untuk Material Kurang
                        </a>
                    </div>
                @elseif($wo->status == 'Scheduled' && count($shortageMatIds) == 0)
                    <div class="card-footer bg-light text-end p-3">
                        <button type="submit" class="btn btn-primary fw-bold shadow-sm"
                            onclick="return confirm('Mulai produksi? Sistem akan memotong stok bahan baku dari rak yang Anda tentukan.')">
                            <i class="bi bi-play-circle-fill"></i> Mulai Produksi & Potong Stok
                        </button>
                    </div>
                @endif

                @if ($wo->status == 'Scheduled')
                    </form>
                @endif
            </div>

            {{-- LOG PROGRESS HARIAN (Khusus On Process) --}}
            @if (in_array($wo->status, ['On Process', 'Completed']))
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-journal-text me-2"></i> Log Progress Harian</h6>
                    </div>
                    <div class="card-body p-3">

                        @if ($wo->status == 'On Process')
                            <form action="{{ route('work-orders.progress', $wo->id) }}" method="POST"
                                class="mb-4 p-3 border rounded bg-light">
                                @csrf
                                <h6 class="fw-bold text-primary mb-3">Lapor Hasil Produksi Hari Ini</h6>
                                <div class="row align-items-end">
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <label class="form-label small fw-bold">Qty Barang Jadi</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="qty_today" class="form-control"
                                                required placeholder="Cth: 100">
                                            <span class="input-group-text">{{ $wo->product->unit->symbol ?? '' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-3 mb-md-0">
                                        <label class="form-label small fw-bold">Pilih Rak (Tujuan)</label>
                                        <select name="rak_id" class="form-select" required>
                                            <option value="" disabled selected>Pilih Rak...</option>
                                            @foreach ($raks as $rak)
                                                <option value="{{ $rak->id }}">{{ $rak->nama_rak }}
                                                    ({{ $rak->status }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <label class="form-label small fw-bold">Catatan / Kendala Shift</label>
                                        <input type="text" name="notes" class="form-control"
                                            placeholder="Mesin sempat mati 1 jam...">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button>
                                    </div>
                                </div>
                            </form>
                        @endif

                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu Laporan</th>
                                    <th>Dilaporkan Oleh</th>
                                    <th class="text-end">Qty Masuk Gudang</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($wo->progress as $log)
                                    <tr>
                                        <td>{{ $log->created_at->format('d M Y - H:i') }}</td>
                                        <td>{{ $log->user->name ?? '-' }}</td>
                                        <td class="text-end fw-bold text-success">+{{ $log->qty_reported }}</td>
                                        <td class="text-muted small">{{ $log->notes ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">Belum ada progress produksi
                                            yang dilaporkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection
