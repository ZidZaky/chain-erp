@extends('layouts.app')

@section('title', 'Dashboard Staff Gudang')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Selamat Datang di Modul Gudang (WMS)</h5>
                    <p class="card-text">Halo {{ auth()->user()->name }}, anda masuk sebagai {{ auth()->user()->role }}.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <h6>Total Lokasi Rak</h6>
                    <h3>{{ $totalRak }} <small class="text-muted">Rak</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h6>Rak Tersedia</h6>
                    <h3>{{ $rakTersedia }} <small class="text-muted">Rak</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-start border-danger border-4">
                <div class="card-body">
                    <h6>Rak Penuh</h6>
                    <h3>{{ $rakPenuh }} <small class="text-muted">Rak</small></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <h6>Rak Maintenance</h6>
                    <h3>{{ $rakMaintenance }} <small class="text-muted">Rak</small></h3>
                </div>
            </div>
        </div>
    </div>
@endsection
