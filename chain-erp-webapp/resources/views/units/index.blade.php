@extends('layouts.app')
@section('title', 'Master Satuan (UoM)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Master Satuan (Unit of Measure)</h3>
        <a href="{{ route('units.create') }}" class="btn btn-primary">+ Tambah Satuan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="unitTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Satuan</th>
                        <th>Simbol</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($units as $index => $unit)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $unit->name }}</td>
                            <td><span class="badge bg-secondary">{{ $unit->symbol }}</span></td>
                            <td>
                                <a href="{{ route('units.edit', $unit->id) }}"
                                    class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('units.destroy', $unit->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus satuan ini? Ini bisa mempengaruhi data material yang menggunakan satuan ini!')">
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
            $('#unitTable').DataTable();
        });
    </script>
@endpush
