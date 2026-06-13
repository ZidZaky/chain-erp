@extends('layouts.app')
@section('title', 'Mulai Stock Opname Baru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">Inisialisasi Stock Opname</h3>
        <a href="{{ route('stock_opname.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold">Konfigurasi Audit Stok</div>
                <div class="card-body">
                    <form action="{{ route('stock_opname.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tanggal Pelaksanaan</label>
                            <input type="date" name="opname_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Cakupan Audit (Lokasi Rak)</label>
                            <select name="rak_id" class="form-select">
                                <option value="">-- Seluruh Gudang (Semua Rak) --</option>
                                @foreach($raks as $rak)
                                    <option value="{{ $rak->id }}">{{ $rak->kode_rak }} - {{ $rak->nama_rak }}</option>
                                @endforeach
                            </select>
                            <div class="form-text text-info">
                                <i class="fas fa-info-circle"></i> Jika dikosongkan, sistem akan menarik seluruh data barang
                                di semua rak.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Catatan / Instruksi</label>
                            <textarea name="notes" class="form-control" rows="3"
                                placeholder="Contoh: Audit rutin bulanan area sparepart..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 shadow"
                                onclick="return confirm('Sistem akan merekam stok saat ini. Lanjutkan?')">
                                <i class="fas fa-play-circle me-1"></i> Mulai Snapshot & Hitung
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
