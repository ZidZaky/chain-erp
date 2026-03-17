@extends('layouts.app')
@section('title', 'Detail Inbound & Quality Control')

@section('content')
    <div class="mb-4">
        <h3>Detail Penerimaan & Quality Control</h3>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold">
                    Informasi Inbound
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">No. Referensi</td>
                            <td>: <strong>{{ $inbound->reference_number }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tipe</td>
                            <td>: {{ $inbound->reference_type }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Produk</td>
                            <td>: {{ $inbound->product->name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jumlah Diharapkan</td>
                            <td>: <span class="fs-5 fw-bold">{{ $inbound->expected_qty }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status</td>
                            <td>:
                                @if($inbound->status == 'Pending QC')
                                    <span class="badge bg-warning text-dark">Pending QC</span>
                                @else
                                    <span class="badge bg-success">Completed</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold">
                    Proses Quality Control (QC)
                </div>
                <div class="card-body">

                    @if($inbound->status == 'Pending QC')
                        <form action="{{ route('inbound.qc.store', $inbound->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-success fw-bold">Jumlah Lolos (Pass)</label>
                                    <input type="number" name="qty_pass" class="form-control border-success"
                                        value="{{ old('qty_pass', $inbound->expected_qty) }}" min="0" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-danger fw-bold">Jumlah Cacat (Reject)</label>
                                    <input type="number" name="qty_reject" class="form-control border-danger"
                                        value="{{ old('qty_reject', 0) }}" min="0" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan Kerusakan (Opsional)</label>
                                <textarea name="notes" class="form-control" rows="2"
                                    placeholder="Isi jika ada barang reject...">{{ old('notes') }}</textarea>
                            </div>

                            <div class="mb-4 p-3 bg-light rounded">
                                <label class="form-label fw-bold">Penempatan Rak (Put-away)</label>
                                <small class="d-block text-muted mb-2">Pilih rak untuk menyimpan barang yang lolos QC.</small>
                                <select name="rak_id" class="form-select">
                                    <option value="">-- Pilih Rak Penyimpanan --</option>
                                    @foreach ($raks as $rak)
                                        <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }} (Kapasitas:
                                            {{ $rak->kapasitas }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('inbound.index') }}" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Hasil QC & Masukkan Rak</button>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-success">Proses QC telah selesai dilakukan.</div>
                        <table class="table table-bordered">
                            <tr>
                                <th>Lolos QC (Pass)</th>
                                <td>{{ $inbound->qc_inspection->qty_pass }} unit</td>
                            </tr>
                            <tr>
                                <th>Cacat (Reject)</th>
                                <td class="text-danger">{{ $inbound->qc_inspection->qty_reject }} unit</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>{{ $inbound->qc_inspection->notes ?: '-' }}</td>
                            </tr>
                        </table>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('inbound.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
