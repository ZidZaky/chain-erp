@extends('layouts.app') {{-- Memanggil file layouts/app.blade.php --}}

@section('title', 'Dashboard Utama')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Selamat Datang di Modul MRP</h5>
                <p class="card-text">Halo {{ auth()->user()->name }}, anda masuk sebagai {{ auth()->user()->role }}.</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Stok Material</h6>
                <h3>120 <small class="text-muted">Items</small></h3>
            </div>
        </div>
    </div>
    </div>
@endsection
