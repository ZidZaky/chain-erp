@extends('layouts.app')
@section('title', 'Daftar Pengiriman (Outbound)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Manajemen Pengiriman (Outbound)</h3>
            <p class="text-muted small">Kelola daftar pengambilan barang, packing, hingga surat jalan.</p>
        </div>
        <a href="{{ route('outbound.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus-circle"></i> Buat Pengiriman Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border" id="outboundTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">No. Outbound</th>
                            <th width="15%">Tanggal Kirim</th>
                            <th width="25%">Penerima & Tujuan</th>
                            <th width="15%" class="text-center">Status</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($outbounds as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <span class="fw-bold text-primary">{{ $item->outbound_number }}</span>
                                    <br>
                                    <small class="text-muted"><i class="fas fa-user-tie"></i>
                                        {{ $item->user->name ?? 'Admin' }}</small>
                                </td>
                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($item->shipping_date)->format('d M Y') }}</strong>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $item->recipient_name }}</span>
                                    <br>
                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;">
                                        {{ $item->shipping_address }}
                                    </small>
                                </td>
                                <td class="text-center">
                                    @php
                                        $badge = match ($item->status) {
                                            'Pending' => 'bg-warning text-dark',
                                            'Picking' => 'bg-info text-white',
                                            'Packing' => 'bg-primary',
                                            'Shipped' => 'bg-success',
                                            'Cancelled' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };

                                        $icon = match ($item->status) {
                                            'Pending' => 'fa-clock',
                                            'Picking' => 'fa-hand-holding-box',
                                            'Packing' => 'fa-box',
                                            'Shipped' => 'fa-truck-fast',
                                            'Cancelled' => 'fa-times-circle',
                                            default => 'fa-circle'
                                        };
                                    @endphp
                                    <span class="badge {{ $badge }} px-3 py-2 shadow-sm">
                                        <i class="fas {{ $icon }} me-1"></i> {{ $item->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        <a href="{{ route('outbound.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info w-100">
                                            <i class="fas fa-eye"></i> Detail / Proses
                                        </a>
                                        @if($item->status == 'Shipped')
                                            <a href="{{ route('outbound.print', $item->id) }}" target="_blank"
                                                class="btn btn-sm btn-outline-danger w-100">
                                                <i class="fas fa-print"></i> Cetak Surat Jalan
                                            </a>
                                        @endif
                                    </div>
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
            $(document).ready(function () {
                $('#outboundTable').DataTable({
                    "order": [[0, "desc"]], // Urutkan dari yang terbaru
                    "language": {
                        "search": "Cari No. Outbound / Penerima:",
                        "lengthMenu": "Tampilkan _MENU_ data per halaman",
                        "zeroRecords": "Data pengiriman tidak ditemukan",
                        "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                        "infoEmpty": "Tidak ada data yang tersedia",
                        "infoFiltered": "(difilter dari _MAX_ total data)"
                    }
                });
            });
        </script>
    @endpush
@endsection