@extends('layouts.app')
@section('title', 'Master Material & Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Material & Produk</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Data</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="productTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode (SKU)</th>
                        <th>Nama Barang</th>
                        <th>Tipe</th>
                        <th>Satuan</th>
                        <th>Stok Saat Ini</th>
                        <th>Min. Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->sku }}</span></td>
                            <td>{{ $item->name }}</td>
                            <td>
                                <span class="badge bg-{{ $item->type == 'Raw Material' ? 'secondary' : 'success' }}">
                                    {{ $item->type }}
                                </span>
                            </td>
                            <td>{{ $item->unit->name ?? '-' }} ({{ $item->unit->symbol ?? '-' }})</td>

                            {{-- Highlight warna merah kalau stok kritis --}}
                            <td
                                class="{{ $item->stock_quantity <= $item->min_stock ? 'text-danger fw-bold' : 'text-success fw-bold' }}">
                                {{ $item->stock_quantity }}
                            </td>

                            <td>{{ $item->min_stock }}</td>
                            <td>
                                <a href="{{ route('products.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-info">Detail</a>

                                <a href="{{ route('products.edit', $item->id) }}"
                                    class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('products.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#productTable').DataTable({
                "order": [
                    [4, "asc"]
                ] // Otomatis mengurutkan dari stok paling sedikit
            });
        });
    </script>
@endpush
