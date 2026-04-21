@extends('layouts.app')
@section('title', 'Manajemen Supplier')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Supplier (Pemasok)</h3>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Tambah Supplier</a>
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
            <table id="supplierTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Contact Person</th>
                        <th>No. Telepon</th>
                        <th>Kota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->code }}</span></td>
                            <td>{{ $item->name }}</td>
                            <td>
                                @if ($item->contacts->count() > 0)
                                    {{ $item->contacts->first()->contact_person }} <br>
                                    @if ($item->contacts->count() > 1)
                                        <span class="badge bg-info"
                                            style="font-size: 0.7rem;">+{{ $item->contacts->count() - 1 }} Kontak
                                            Lain</span>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">Belum ada kontak</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->contacts->count() > 0)
                                    {{ $item->contacts->first()->phone }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->city ?? '-' }}</td>
                            <td>
                                <a href="{{ route('suppliers.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-info">Detail</a>
                                <a href="{{ route('suppliers.edit', $item->id) }}"
                                    class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('suppliers.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data supplier ini?')">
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
            $('#supplierTable').DataTable();
        });
    </script>
@endpush
