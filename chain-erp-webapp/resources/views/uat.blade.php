@extends('layouts.app')
@section('title', 'User Acceptance Test (UAT)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">User Acceptance Test (UAT)</h3>
            <p class="text-muted small">Silakan selesaikan pengujian SUS berikut untuk membantu kami meningkatkan ERP CHAIN.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0 bg-light rounded" style="height: 85vh; overflow: hidden;">
            <iframe src="https://app.useberry.com/t/WqoumnHDBfsSJi/" width="100%" height="100%" frameborder="0" class="rounded" style="border: none;"></iframe>
        </div>
    </div>
@endsection
