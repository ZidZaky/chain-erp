@extends('layouts.app')
@section('title', 'Edit Material/Produk')

@section('content')
    <div class="mb-4">
        <h3>Edit Data: {{ $product->name }}</h3>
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

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang (SKU)</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}"
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Barang</label>
                        <select name="type" class="form-select" required>
                            <option value="Raw Material"
                                {{ old('type', $product->type) == 'Raw Material' ? 'selected' : '' }}>Raw Material (Bahan
                                Baku)</option>
                            <option value="Finished Good"
                                {{ old('type', $product->type) == 'Finished Good' ? 'selected' : '' }}>Finished Good (Barang
                                Jadi)</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan (UoM)</label>
                        <select name="unit_id" class="form-select" required>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}"
                                    {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->name }} ({{ $unit->symbol }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Batas Minimal Stok</label>
                        <input type="number" step="0.01" name="min_stock" class="form-control"
                            value="{{ old('min_stock', $product->min_stock) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Saat Ini</label>
                        <input type="number" class="form-control bg-light" value="{{ $product->stock_quantity }}"
                            readonly>
                        <small class="text-danger">*Stok hanya bisa berubah lewat transaksi
                            Inbound/Outbound/Produksi.</small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Pilih Supplier Penyedia (Bisa lebih dari 1)</label>
                        <select name="supplier_ids[]" class="form-select" multiple style="height: 120px;">
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->id }}"
                                    {{ $product->suppliers->contains($sup->id) ? 'selected' : '' }}>
                                    {{ $sup->code }} - {{ $sup->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong>
                            (Mac) untuk memilih lebih dari satu.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan / Deskripsi (Opsional)</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
