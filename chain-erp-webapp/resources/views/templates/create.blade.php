@extends('layouts.app')
@section('title', 'Buat Template Dokumen')

@section('content')
    <div class="mb-4">
        <h3>Buat Template Baru</h3>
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

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Dokumen</label>
                        <input type="text" name="document_code" class="form-control" placeholder="Contoh: INVOICE"
                            required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nama Dokumen</label>
                        <input type="text" name="document_name" class="form-control" placeholder="Contoh: Cetak Tagihan"
                            required>
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">1. Identitas & Kop Perusahaan</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kontak (Telepon / Email)</label>
                        <input type="text" name="company_contact" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="company_address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Upload Kop Surat (Opsional - Format PNG/JPG)</label>
                        <input type="file" name="kop_image" class="form-control" accept="image/png, image/jpeg">
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">2. Isi Konten Dokumen</h5>
                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Kalimat Pembuka</label>
                        <textarea name="opening_text" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Kalimat Penutup / S&K</label>
                        <textarea name="closing_text" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">3. Pengesahan / Tanda Tangan</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Penandatangan</label>
                        <input type="text" name="signatory_name" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jabatan</label>
                        <input type="text" name="signatory_role" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Upload Tanda Tangan (Opsional - Format PNG Transparan)</label>
                        <input type="file" name="ttd_image" class="form-control" accept="image/png, image/jpeg">
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('templates.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
@endsection
