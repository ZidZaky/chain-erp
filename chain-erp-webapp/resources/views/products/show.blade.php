@extends('layouts.app')
@section('title', 'Detail Produk / Material')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">Detail: {{ $product->name }}</h3>
            <span class="text-muted">SKU: {{ $product->sku }}</span>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Informasi Umum</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="40%" class="text-muted">Kode Barang (SKU)</td>
                            <td class="fw-bold">: {{ $product->sku }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tipe</td>
                            <td>:
                                <span class="badge bg-{{ $product->type == 'Raw Material' ? 'secondary' : 'success' }}">
                                    {{ $product->type }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Satuan</td>
                            <td class="fw-bold">: {{ $product->unit->name ?? '-' }} ({{ $product->unit->symbol ?? '-' }})
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Harga Beli</td>
                            <td class="fw-bold">: Rp {{ number_format($product->purchase_price ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Harga Jual</td>
                            <td class="fw-bold">: Rp {{ number_format($product->selling_price ?? 0, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Stok Saat Ini</td>
                            <td
                                class="fw-bold fs-5 {{ $product->stock_quantity <= $product->min_stock ? 'text-danger' : 'text-success' }}">
                                : {{ $product->stock_quantity }}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Batas Minimal Stok</td>
                            <td>: {{ $product->min_stock }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Deskripsi</td>
                            <td>: {{ $product->description ?? 'Tidak ada deskripsi.' }}</td>
                        </tr>
                    </table>

                    <div class="mt-4 text-center">
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-warning w-100">
                            <i class="bi bi-pencil-square me-1"></i> Edit Data Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-truck me-2 text-success"></i>Daftar Supplier Penyedia</h5>
                </div>
                <div class="card-body p-0">
                    @if ($product->suppliers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Kode Supplier</th>
                                        <th>Nama Perusahaan</th>
                                        <th>Kota</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product->suppliers as $index => $supplier)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="fw-bold">{{ $supplier->code }}</td>
                                            <td>{{ $supplier->name }}</td>
                                            <td>{{ $supplier->city ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('suppliers.show', $supplier->id) }}"
                                                    class="btn btn-sm btn-outline-info">
                                                    Lihat Profil
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-shop-window fs-1 d-block mb-2"></i>
                            Barang ini belum dikaitkan dengan Supplier mana pun.<br>
                            <small>(Biasanya karena ini adalah Barang Jadi / Produksi Internal)</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
