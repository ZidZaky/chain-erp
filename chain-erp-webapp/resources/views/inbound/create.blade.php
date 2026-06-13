@extends('layouts.app')
@section('title', 'Tambah Data Inbound')

@section('content')
    <div class="mb-4">
        <h3>Catat Penerimaan Barang Baru</h3>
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

            <form action="{{ route('inbound.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Referensi (PO / Prod Order)</label>
                        <input type="text" name="reference_number" class="form-control"
                            value="{{ old('reference_number') }}" placeholder="Contoh: PO-2026-001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Referensi</label>
                        <select name="reference_type" class="form-select" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="Purchase Order" {{ old('reference_type') == 'Purchase Order' ? 'selected' : '' }}>
                                Purchase Order (Dari Supplier)</option>
                            <option value="Production Order" {{ old('reference_type') == 'Production Order' ? 'selected' : '' }}>Production Order (Dari Pabrik)</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Produk / Material</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->kode_produk ?? $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Diharapkan (Expected Qty)</label>
                        <input type="number" name="expected_qty" class="form-control" value="{{ old('expected_qty') }}"
                            min="1" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Terima</label>
                        <input type="date" name="received_date" class="form-control"
                            value="{{ old('received_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('inbound.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Inbound</button>
                </div>
            </form>
        </div>
    </div>
@endsection
