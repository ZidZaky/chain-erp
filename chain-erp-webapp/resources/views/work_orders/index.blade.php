@extends('layouts.app')
@section('title', 'Daftar Work Order (SPK)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Surat Perintah Kerja (SPK)</h3>
            <p class="text-muted mb-0">Monitoring status produksi dan jadwal kerja pabrik.</p>
        </div>
        <a href="{{ route('work-orders.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Buat SPK Baru</a>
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
            <table id="woTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>No. SPK</th>
                        <th>Barang Jadi (Target)</th>
                        <th>Qty</th>
                        <th>Jadwal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($workOrders as $item)
                        <tr>
                            <td><span class="fw-bold text-primary">{{ $item->wo_number }}</span></td>
                            <td>{{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->qty_target }} {{ $item->product->unit->symbol ?? '' }}</td>
                            <td>{{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->format('d M Y') : '-' }}
                            </td>
                            <td>
                                @php
                                    $badgeColor = 'secondary';
                                    if ($item->status == 'Scheduled') {
                                        $badgeColor = 'info text-dark';
                                    }
                                    if ($item->status == 'On Process') {
                                        $badgeColor = 'warning text-dark';
                                    }
                                    if ($item->status == 'Completed') {
                                        $badgeColor = 'success';
                                    }
                                    if ($item->status == 'Canceled') {
                                        $badgeColor = 'danger';
                                    }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">{{ $item->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('work-orders.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-dark">Detail & Proses</a>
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
            $('#woTable').DataTable({
                "order": [
                    [0, "desc"]
                ]
            });
        });
    </script>
@endpush
