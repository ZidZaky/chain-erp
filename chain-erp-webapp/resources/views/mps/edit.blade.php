@extends('layouts.app')
@section('title', 'Edit Rencana Produksi')

@section('content')
    <div class="mb-4">
        <h3>Edit Rencana Produksi (MPS)</h3>
    </div>

    <div class="card shadow-sm border-0 col-md-8">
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

            <form action="{{ route('mps.update', $mps->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Produk Jadi (Finished Good)</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($finishedGoods as $fg)
                            <option value="{{ $fg->id }}" {{ $mps->product_id == $fg->id ? 'selected' : '' }}>{{ $fg->sku }} - {{ $fg->name }} (Resep Aktif
                                Tersedia)</option>
                        @endforeach
                    </select>
                    <small class="text-muted">*Hanya menampilkan produk yang memiliki Bill of Materials dengan status
                        Aktif.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Target Tanggal Produksi</label>
                        <input type="date" name="target_date" class="form-control"
                            value="{{ old('target_date', $mps->target_date) }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kuantitas Produksi (Qty)</label>
                        <input type="number" step="0.01" name="qty_plan" class="form-control"
                            value="{{ old('qty_plan', $mps->qty_plan) }}" placeholder="Contoh: 100" required>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('mps.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Rencana</button>
                </div>
            </form>
        </div>
    </div>
@endsection
