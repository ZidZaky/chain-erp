@extends('layouts.app')
@section('title', 'Detail Supplier')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">Detail Profil Pemasok</h3>
            <span class="text-muted">ID: {{ $supplier->code }}</span>
        </div>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-building me-2 text-primary"></i>Informasi Perusahaan</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%" class="text-muted">Kode Supplier</td>
                            <td class="fw-bold">: {{ $supplier->code }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama Perusahaan</td>
                            <td class="fw-bold">: {{ $supplier->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kota</td>
                            <td>: {{ $supplier->city ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Alamat Lengkap</td>
                            <td>: {{ $supplier->address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Terdaftar Sejak</td>
                            <td>: {{ $supplier->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4 text-center">
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-outline-warning w-100">
                            <i class="bi bi-pencil-square me-1"></i> Edit Data Pemasok
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-success"></i>Daftar Kontak Person</h5>
                </div>
                <div class="card-body p-0">
                    @if ($supplier->contacts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama Kontak</th>
                                        <th>Telepon / WA</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($supplier->contacts as $index => $contact)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="fw-bold">{{ $contact->contact_person }}</td>
                                            <td>
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}"
                                                    target="_blank" class="text-decoration-none text-success">
                                                    <i class="bi bi-whatsapp me-1"></i> {{ $contact->phone }}
                                                </a>
                                            </td>
                                            <td>
                                                @if ($contact->email)
                                                    <a href="mailto:{{ $contact->email }}" class="text-decoration-none">
                                                        <i class="bi bi-envelope me-1"></i> {{ $contact->email }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-person-x fs-1 d-block mb-2"></i>
                            Belum ada data kontak person yang ditambahkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-warning"></i>Katalog Material yang Disediakan</h5>
        </div>
        <div class="card-body">
            @if ($supplier->products->count() > 0)
                <div class="row g-3">
                    @foreach ($supplier->products as $product)
                        <div class="col-md-3">
                            <div class="p-3 border rounded bg-light h-100 position-relative">
                                <small class="text-muted d-block">{{ $product->sku }}</small>
                                <span class="fw-bold d-block mb-2">{{ $product->name }}</span>
                                <span
                                    class="badge bg-{{ $product->type == 'Raw Material' ? 'secondary' : 'success' }}">{{ $product->type }}</span>

                                <a href="{{ route('products.show', $product->id) }}" class="stretched-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-basket fs-1 d-block mb-2"></i>
                    Belum ada material atau produk yang dikaitkan dengan supplier ini.
                </div>
            @endif
        </div>
    </div>
@endsection
