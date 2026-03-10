@extends('layouts.app')
@section('title', 'Master Lokasi Rak')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Master Lokasi Rak</h3>
        <a href="{{ route('rak.create') }}" class="btn btn-primary">+ Tambah Rak Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table class="table table-striped table-bordered" id="rakTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Lokasi</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($raks as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->kode_rak }}</td>
                            <td>{{ $item->nama_rak }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->kapasitas }} Pallet/Unit</td>
                            <td>
                                @if($item->status == 'Tersedia')
                                    <span class="badge bg-success">Tersedia</span>
                                @elseif($item->status == 'Penuh')
                                    <span class="badge bg-danger">Penuh</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('rak.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('rak.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus rak {{ $item->kode_rak }}?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                $('#rakTable').DataTable();
            });
        </script>
    @endpush
@endsection
