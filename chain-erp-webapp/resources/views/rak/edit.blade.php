@extends('layouts.app')
@section('title', 'Edit Lokasi Rak')

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h3>Edit Data Rak: {{ $rak->kode_rak }}</h3>
        <a href="{{ route('rak.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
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
                        <label class="form-label fw-bold">Kode Rak</label>
                        <input type="text" name="kode_rak" class="form-control"
                            value="{{ old('kode_rak', $rak->kode_rak) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control"
                            value="{{ old('nama_rak', $rak->nama_rak) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Lokasi / Zona</label>
                        <select name="lokasi" id="lokasi-select" class="form-select @error('lokasi') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Lokasi --</option>
                            <option value="Zona A (Raw Material)" {{ old('lokasi', $rak->lokasi) == 'Zona A (Raw Material)' ? 'selected' : '' }}>Zona A (Raw Material)</option>
                            <option value="Zona B (Finished Goods)" {{ old('lokasi', $rak->lokasi) == 'Zona B (Finished Goods)' ? 'selected' : '' }}>Zona B (Finished Goods)</option>
                            <option value="Zona C (Karantina / QC)" {{ old('lokasi', $rak->lokasi) == 'Zona C (Karantina / QC)' ? 'selected' : '' }}>Zona C (Karantina / QC)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kapasitas Maksimal (Pcs/Unit)</label>
                        <input type="number" name="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror"
                            value="{{ old('kapasitas', $rak->kapasitas) }}" min="1" max="1000000" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tipe Rak</label>
                        <select name="tipe_rak" id="tipe-rak-select"
                            class="form-select @error('tipe_rak') is-invalid @enderror" required>
                            <option value="Reguler" {{ old('tipe_rak', $rak->tipe_rak) == 'Reguler' ? 'selected' : '' }}>
                                Reguler</option>
                            <option value="Karantina" {{ old('tipe_rak', $rak->tipe_rak) == 'Karantina' ? 'selected' : '' }}>
                                Karantina (QC Reject Only)</option>
                        </select>

                        @error('tipe_rak')
                            <div class="invalid-feedback d-block">
                                <strong>{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status Operational</label>
                        <select name="status" class="form-select" required>
                            <option value="Tersedia" {{ old('status', $rak->status) == 'Tersedia' ? 'selected' : '' }}>Aktif /
                                Tersedia</option>
                            <option value="Maintenance" {{ old('status', $rak->status) == 'Maintenance' ? 'selected' : '' }}>
                                Maintenance (Perbaikan)</option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback d-block">
                                <strong>{{ $message }}</strong>
                            </div>
                        @enderror

                        <div class="mt-2 p-2 bg-light rounded border">
                            <small class="text-danger">
                                <i class="bi bi-info-circle-fill"></i>
                                <strong>Penting:</strong> Perubahan tipe rak (Reguler <-> Karantina) serta status
                                    <strong>Maintenance</strong> hanya diizinkan jika kondisi fisik rak sedang kosong (0
                                    barang).
                            </small>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-warning px-4 fw-bold">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lokasiSelect = document.getElementById('lokasi-select');
            const tipeRakSelect = document.getElementById('tipe-rak-select');

            lokasiSelect.addEventListener('change', function () {
                if (lokasiSelect.value === 'Zona C (Karantina / QC)') {
                    tipeRakSelect.value = 'Karantina';
                } else if (lokasiSelect.value === 'Zona A (Raw Material)' || lokasiSelect.value === 'Zona B (Finished Goods)') {
                    tipeRakSelect.value = 'Reguler';
                }
            });
        });
    </script>
@endsection
