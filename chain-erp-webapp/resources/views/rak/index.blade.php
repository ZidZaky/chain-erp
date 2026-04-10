@extends('layouts.app')
@section('title', 'Master Lokasi Rak')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Manajemen Rak dan Inventaris</h3>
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
                        <th>Kode & Nama</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Keterisian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($raks as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-bold">{{ $item->kode_rak }}</span><br>
                                <small class="text-muted">{{ $item->nama_rak }}</small>
                            </td>
                            <td>
                                @if($item->tipe_rak == 'Karantina')
                                    <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> Karantina</span>
                                @else
                                    <span class="badge bg-primary">Reguler</span>
                                @endif
                            </td>
                            <td>{{ $item->lokasi }}</td>
                            <td style="width: 200px;">
                                @php
                                    $color = 'success';
                                    if ($item->persentase >= 100)
                                        $color = 'danger';
                                    elseif ($item->persentase >= 80)
                                        $color = 'warning';
                                @endphp
                                <div class="d-flex align-items-center">
                                    <div class="progress w-100 me-2" style="height: 10px;">
                                        <div class="progress-bar bg-{{ $color }}" role="progressbar"
                                            style="width: {{ $item->persentase }}%"></div>
                                    </div>
                                    <small>{{ number_format($item->persentase, 0) }}%</small>
                                </div>
                                <small class="text-muted" style="font-size: 10px;">{{ $item->products->sum('pivot.qty') }} /
                                    {{ $item->kapasitas }}</small>
                            </td>
                            <td>
                                @if($item->status == 'Maintenance')
                                    <span class="badge bg-secondary"><i class="bi bi-tools"></i> Maintenance</span>

                                @else
                                    @php
                                        $totalIsi = $item->products->sum('pivot.qty');
                                        $persen = ($item->kapasitas > 0) ? ($totalIsi / $item->kapasitas) * 100 : 0;
                                    @endphp

                                    @if($persen >= 100)
                                        <span class="badge bg-danger">Penuh</span>
                                    @elseif($persen >= 80)
                                        <span class="badge bg-warning text-dark">Hampir Penuh</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('rak.show', $item->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                                    <a href="{{ route('rak.edit', $item->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                </div>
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