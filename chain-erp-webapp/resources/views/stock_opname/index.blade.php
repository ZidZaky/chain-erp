@extends('layouts.app')
@section('title', 'Manajemen Stock Opname')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Manajemen Stock Opname (SO)</h3>
            <p class="text-muted small">Riwayat dan jadwal audit inventaris fisik gudang.</p>
        </div>
        <a href="{{ route('stock_opname.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-clipboard-check"></i> Buat Dokumen SO Baru
        </a>
    </div>
    @include('components.auth-messages')

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border" id="soTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">No. Dokumen</th>
                            <th width="15%">Tgl Pelaksanaan</th>
                            <th width="20%">Dibuat Oleh</th>
                            <th width="15%" class="text-center">Status</th>
                            <th width="25%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opnames as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <span class="fw-bold text-primary">{{ $item->document_number }}</span>
                                </td>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($item->opname_date)->format('d M Y') }}</strong>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $item->creator->name ?? 'Sistem' }}</span><br>
                                    <small class="text-muted">Di-ACC: {{ $item->approver->name ?? '-' }}</small>
                                </td>
                                <td class="text-center">
                                    @php
                                        $badge = match ($item->status) {
                                            'Draft' => 'bg-secondary',
                                            'Counting' => 'bg-info text-dark',
                                            'Need Approval' => 'bg-warning text-dark',
                                            'Completed' => 'bg-success',
                                            'Cancelled' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }} px-3 py-2 shadow-sm">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($item->status == 'Counting')
                                        <a href="{{ route('stock_opname.show', $item->id) }}"
                                            class="btn btn-sm btn-info text-white w-100 mb-1">
                                            <i class="fas fa-edit"></i> Lanjut Hitung Fisik
                                        </a>
                                    @elseif($item->status == 'Need Approval')
                                        <a href="{{ route('stock_opname.show', $item->id) }}"
                                            class="btn btn-sm btn-warning text-dark w-100 mb-1 fw-bold">
                                            <i class="fas fa-clipboard-list"></i> Cek Selisih & ACC
                                        </a>
                                    @else
                                        <a href="{{ route('stock_opname.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-secondary w-100 mb-1">
                                            <i class="fas fa-eye"></i> Lihat Laporan
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#soTable').DataTable({
                    "order": [
                        [0, "desc"]
                    ],
                    "language": {
                        "search": "Cari Dokumen:",
                        "lengthMenu": "Tampilkan _MENU_ data",
                        "zeroRecords": "Data SO tidak ditemukan"
                    }
                });
            });
        </script>
    @endpush
@endsection
