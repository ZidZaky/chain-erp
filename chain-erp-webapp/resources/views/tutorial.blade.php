@extends('layouts.app')
@section('title', 'Panduan Penggunaan (User Manual)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Tutorial Penggunaan Aplikasi</h3>
            <p class="text-muted small">Buku panduan interaktif (User Manual) operasional ERP CHAIN.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-2 bg-light rounded">
            <iframe allowfullscreen="allowfullscreen" allow="clipboard-write" scrolling="no" class="fp-iframe rounded"
                src="https://heyzine.com/flip-book/bba08d1672.html"
                style="border: 1px solid lightgray; width: 100%; height: 80vh;">
            </iframe>
        </div>
    </div>
@endsection
