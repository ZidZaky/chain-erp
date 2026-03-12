@extends('layouts.app')
@section('title', 'Edit Lokasi Rak')

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h3>Edit Data Rak: {{ $rak->kode_rak }}</h3>
        <a href="{{ route('rak.index') }}" class="btn btn-secondary">
            < Kembali</a>
    </div>

    <div class="card shadow-sm border-0 w-100">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('rak.update', $rak->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Rak</label>
                        <input type="text" name="kode_rak" class="form-control"
                            value="{{ old('kode_rak', $rak->kode_rak) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control"
                            value="{{ old('nama_rak', $rak->nama_rak) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <select name="lokasi" class="form-select" required>
                            <option value="Zona A (Raw Material)" {{ old('lokasi', $rak->lokasi) == 'Zona A (Raw Material)' ? 'selected' : '' }}>Zona A (Raw Material)</option>
                            <option value="Zona B (Finished Goods)" {{ old('lokasi', $rak->lokasi) == 'Zona B (Finished Goods)' ? 'selected' : '' }}>Zona B (Finished Goods)</option>
                            <option value="Zona C (Karantina / QC)" {{ old('lokasi', $rak->lokasi) == 'Zona C (Karantina / QC)' ? 'selected' : '' }}>Zona C (Karantina / QC)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control"
                            value="{{ old('kapasitas', $rak->kapasitas) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Rak</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia" {{ old('status', $rak->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia
                        </option>
                        <option value="Penuh" {{ old('status', $rak->status) == 'Penuh' ? 'selected' : '' }}>Penuh</option>
                        <option value="Maintenance" {{ old('status', $rak->status) == 'Maintenance' ? 'selected' : '' }}>
                            Maintenance / Perbaikan</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-warning px-4">Update Data Rak</button>
                </div>
            </form>
            <form action="{{ route('rak.destroy', $rak->id) }}" method="POST" class="mt-5 pt-3 border-top border-danger">
                @csrf
                @method('DELETE')
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded">
                    <div>
                        <strong class="text-danger d-block">Danger Zone</strong>
                        <small class="text-muted">Menghapus rak ini akan menghilangkan datanya secara permanen dari
                            sistem.</small>
                    </div>
                    <button type="submit" class="btn btn-outline-danger"
                        onclick="return confirm('Yakin ingin menghapus rak {{ $rak->kode_rak }} secara permanen?')">
                        Hapus Rak
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
