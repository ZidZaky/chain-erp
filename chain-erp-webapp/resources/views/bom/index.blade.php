@extends('layouts.app')
@section('title', 'Master Bill of Materials')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Bill of Materials</h3>
        <a href="{{ route('bom.create') }}" class="btn btn-primary">+ Buat Resep Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="bomTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode Resep</th>
                        <th>Produk Jadi (FG)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($boms as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->bom_code }}</span></td>
                            <td>{{ $item->product->sku ?? '-' }} - {{ $item->product->name ?? 'Produk Dihapus' }}</td>
                            <td>
                                <span class="badge bg-{{ $item->is_active ? 'success' : 'danger' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('bom.show', $item->id) }}" class="btn btn-sm btn-outline-info">Detail</a>

                                <a href="{{ route('bom.edit', $item->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>

                                <form action="{{ route('bom.duplicate', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Duplikasi Resep ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-secondary">Copy</button>
                                </form>

                                <form action="{{ route('bom.toggle', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin mengubah status resep ini?')">
                                    @csrf
                                    <button class="btn btn-sm {{ $item->is_active ? 'btn-danger' : 'btn-success' }}">
                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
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
            $('#bomTable').DataTable();
        });
    </script>
@endpush
