@extends('layouts.app')
@section('title', 'Edit Material/Produk')

@section('content')
    <div class="mb-4">
        <h3>Edit Data: {{ $product->name }}</h3>
    </div>

    <div class="card shadow-sm border-0 col-md-10">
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

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Barang (SKU)</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tipe Barang</label>
                        <select name="type" class="form-select" required>
                            <option value="Raw Material" {{ old('type', $product->type) == 'Raw Material' ? 'selected' : '' }}>Raw Material</option>
                            <option value="Finished Good" {{ old('type', $product->type) == 'Finished Good' ? 'selected' : '' }}>Finished Good</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Satuan (UoM)</label>
                        <select name="unit_id" class="form-select" required>
                            @foreach ($units as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}> {{ $unit->name }} ({{ $unit->symbol }}) </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Batas Minimal Stok</label>
                        <input type="number" step="0.01" name="min_stock" class="form-control"
                            value="{{ old('min_stock', $product->min_stock) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3" id="purchase_price_wrapper">
                        <label class="form-label">Harga Beli (purchase_price)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="0.01" min="0" name="purchase_price" class="form-control"
                                value="{{ old('purchase_price', $product->purchase_price) }}">
                        </div>
                        <small class="text-muted">Harga beli untuk Raw Material.</small>
                    </div>
                    <div class="col-md-6 mb-3" id="selling_price_wrapper">
                        <label class="form-label">Harga Jual (selling_price)</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" step="0.01" min="0" name="selling_price" class="form-control"
                                value="{{ old('selling_price', $product->selling_price) }}">
                        </div>
                        <small class="text-muted">Harga jual untuk Finished Good.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Supplier Penyedia</label>
                    <select name="supplier_ids[]" class="form-select" multiple style="height: 100px;">
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ $product->suppliers->contains($sup->id) ? 'selected' : '' }}>
                                {{ $sup->code }} - {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan / Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="2">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mt-5 mb-4 border-bottom pb-2">
                    <h5 class="fw-bold text-primary mb-0"><i class="fas fa-clipboard-check"></i> Pengaturan Standar Mutu QC
                    </h5>
                    <small class="text-muted">Standar kesesuaian ini akan muncul sebagai panduan di layar Staf Gudang saat
                        penerimaan Inbound.</small>
                </div>

                <div class="row bg-light p-3 rounded mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Foto Referensi (Tampak Depan)</label>
                        @if($product->qc_image_primary)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->qc_image_primary) }}" alt="QC Primary"
                                    class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="qc_image_primary" class="form-control" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto lama.</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Foto Referensi (Detail/Samping)</label>
                        @if($product->qc_image_secondary)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->qc_image_secondary) }}" alt="QC Secondary"
                                    class="img-thumbnail" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="qc_image_secondary" class="form-control" accept="image/*">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold d-block">Daftar Kriteria Standar Kelulusan (Good Condition)</label>
                        <small class="text-muted d-block mb-2">Tuliskan syarat kondisi fisik barang yang dianggap
                            BAGUS/LAYAK.</small>

                        @php
                            $checklists = json_decode($product->qc_checklist, true) ?? [];
                        @endphp

                        <div id="qc-checklist-container">
                            @if(count($checklists) > 0)
                                @foreach($checklists as $index => $item)
                                    <div class="input-group mb-2 qc-item">
                                        <span class="input-group-text bg-white border-end-0"><i
                                                class="fas fa-check text-success"></i></span>
                                        <input type="text" name="qc_checklist_items[]" class="form-control border-start-0 ps-0"
                                            value="{{ $item }}" required>
                                        <button type="button" class="btn btn-outline-danger btn-remove-qc"><i
                                                class="fas fa-trash"></i></button>
                                    </div>
                                @endforeach
                            @else
                                <div class="input-group mb-2 qc-item">
                                    <span class="input-group-text bg-white border-end-0"><i
                                            class="fas fa-check text-success"></i></span>
                                    <input type="text" name="qc_checklist_items[]" class="form-control border-start-0 ps-0"
                                        placeholder="Contoh: Kaca helm mulus dan bening" required>
                                    <button type="button" class="btn btn-outline-danger btn-remove-qc"><i
                                            class="fas fa-trash"></i></button>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-success mt-2" id="btn-add-qc">
                            <i class="fas fa-plus"></i> Tambah Kriteria Kelulusan
                        </button>
                    </div>
                </div>

                {{-- PERBAIKAN: Menutup Tag Form dan Menambahkan Tombol Submit --}}
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Update Data & Standar QC</button>
                </div>
            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('qc-checklist-container');

            document.getElementById('btn-add-qc').addEventListener('click', function () {
                const html = `
                    <div class="input-group mb-2 qc-item">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-check text-success"></i></span>
                        <input type="text" name="qc_checklist_items[]" class="form-control border-start-0 ps-0" placeholder="Ketik kriteria kelulusan barang..." required>
                        <button type="button" class="btn btn-outline-danger btn-remove-qc"><i class="fas fa-trash"></i></button>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', html);
            });

            container.addEventListener('click', function (e) {
                if (e.target.classList.contains('btn-remove-qc') || e.target.closest('.btn-remove-qc')) {
                    if (container.querySelectorAll('.qc-item').length > 1) {
                        e.target.closest('.qc-item').remove();
                    } else {
                        alert('Minimal harus ada 1 kriteria QC!');
                    }
                }
            });
        });
    </script>
@endpush
