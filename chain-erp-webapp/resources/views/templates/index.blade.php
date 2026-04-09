@extends('layouts.app')
@section('title', 'Manajemen Template Dokumen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Pengaturan Template Dokumen Cetak</h3>
            <p class="text-muted mb-0">Kelola kop surat, kalimat pembuka, dan penandatangan untuk PDF/Print.</p>
        </div>
        <a href="{{ route('templates.create') }}" class="btn btn-primary">+ Buat Template Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($templates as $item)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge bg-primary mb-2">Kode: {{ $item->document_code }}</span>
                                <h4 class="card-title fw-bold">{{ $item->document_name }}</h4>
                            </div>
                            <i class="bi bi-file-earmark-pdf fs-1 text-danger opacity-50"></i>
                        </div>

                        <p class="mb-1 small"><strong>Perusahaan:</strong> {{ $item->company_name }}</p>
                        <p class="mb-3 small"><strong>TTD Default:</strong> {{ $item->signatory_name }}
                            ({{ $item->signatory_role }})</p>

                        <div class="d-flex gap-2 mt-3">
                            <a href="{{ route('templates.edit', $item->id) }}"
                                class="btn btn-outline-primary flex-grow-1"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('templates.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Hapus template ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
