@extends('layouts.app')
@section('title', 'Tambah Lokasi Rak')

@section('content')
    <div class="mb-4">
        <h3>Tambah Lokasi Rak Baru</h3>
    </div>

    <div class="card shadow-sm border-0 w-100">
        <div class="card-body p-4">
            {{-- Menampilkan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('rak.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Rak</label>
                        <input type="text" name="kode_rak" class="form-control" value="{{ old('kode_rak') }}"
                            placeholder="Contoh: RK-A01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control" value="{{ old('nama_rak') }}"
                            placeholder="Contoh: Rak Bahan Baku A1" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <select name="lokasi" class="form-select" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <option value="Zona A (Raw Material)" {{ old('lokasi') == 'Zona A (Raw Material)' ? 'selected' : '' }}>Zona A (Raw Material)</option>
                            <option value="Zona B (Finished Goods)" {{ old('lokasi') == 'Zona B (Finished Goods)' ? 'selected' : '' }}>Zona B (Finished Goods)</option>
                            <option value="Zona C (Karantina / QC)" {{ old('lokasi') == 'Zona C (Karantina / QC)' ? 'selected' : '' }}>Zona C (Karantina / QC)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kapasitas Maksimal (Unit/Pallet)</label>
                        <input type="number" name="kapasitas" class="form-control" value="{{ old('kapasitas', 0) }}"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Rak</label>
                        <select name="tipe_rak" class="form-select" required>
                            <option value="Reguler" {{ old('tipe_rak') == 'Reguler' ? 'selected' : '' }}>Reguler (Penyimpanan
                                Umum)</option>
                            <option value="Karantina" {{ old('tipe_rak') == 'Karantina' ? 'selected' : '' }}>Karantina (Barang
                                Cacat/Reject)</option>
                        </select>
                        <small class="text-muted">Barang reject QC akan otomatis masuk ke rak bertipe Karantina.</small>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Status Rak</label>
                    <select name="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Penuh" {{ old('status') == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance /
                            Perbaikan</option>
                    </select>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('rak.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection