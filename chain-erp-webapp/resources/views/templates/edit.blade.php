@extends('layouts.app')
@section('title', 'Edit Template Dokumen')

@section('content')
    <div class="mb-4">
        <h3>Edit Format: {{ $template->document_name }}</h3>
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
            <form action="{{ route('templates.update', $template->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Dokumen</label>
                        <input type="text" name="document_code" class="form-control bg-light"
                            value="{{ $template->document_code }}" readonly>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nama Dokumen</label>
                        <input type="text" name="document_name" class="form-control"
                            value="{{ $template->document_name }}" required>
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">1. Identitas / Kop Perusahaan</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Perusahaan (Header)</label>
                        <input type="text" name="company_name" class="form-control"
                            value="{{ $template->company_name }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kontak (Telepon / Email)</label>
                        <input type="text" name="company_contact" class="form-control"
                            value="{{ $template->company_contact }}">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="company_address" class="form-control" rows="2">{{ $template->company_address }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Upload Kop Surat (Ganti Baru)</label>
                        <input type="file" name="kop_image" class="form-control" accept="image/png, image/jpeg">
                        @if ($template->kop_image)
                            <div class="mt-2"><small class="text-success">✔ Kop Surat sudah ter-upload.</small></div>
                        @endif
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">2. Isi Konten Dokumen</h5>
                <div class="row mb-4">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Kalimat Pengantar / Pembuka</label>
                        <textarea name="opening_text" class="form-control" rows="2">{{ $template->opening_text }}</textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Kalimat Penutup / Syarat & Ketentuan</label>
                        <textarea name="closing_text" class="form-control" rows="2">{{ $template->closing_text }}</textarea>
                    </div>
                </div>

                <h5 class="text-primary border-bottom pb-2 mb-3">3. Pengesahan / Tanda Tangan</h5>
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Penandatangan</label>
                        <input type="text" name="signatory_name" class="form-control"
                            value="{{ $template->signatory_name }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jabatan</label>
                        <input type="text" name="signatory_role" class="form-control"
                            value="{{ $template->signatory_role }}">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Upload Tanda Tangan (Ganti Baru)</label>
                        <input type="file" name="ttd_image" class="form-control" accept="image/png, image/jpeg">
                        @if ($template->ttd_image)
                            <div class="mt-2"><img src="{{ asset('storage/' . $template->ttd_image) }}" width="100"
                                    class="border p-1 bg-white"></div>
                        @endif
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('templates.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Template</button>
                </div>
            </form>
        </div>
    </div>
@endsection
