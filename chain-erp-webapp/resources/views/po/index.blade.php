@extends('layouts.app')
@section('title', 'Daftar Purchase Order')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Purchase Order (PO) Material</h3>
        <a href="{{ route('po.create') }}" class="btn btn-primary">+ Buat Draft PO Baru</a>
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
            <table id="poTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Nomor PO</th>
                        <th>Tanggal Order</th>
                        <th>Supplier</th>
                        <th>Total Harga</th>
                        <th>Keuangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchaseOrders as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->po_number }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d M Y') }}</td>
                            <td>{{ $item->supplier->name ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $payColor = 'secondary';
                                    if ($item->payment_status == 'Hutang') {
                                        $payColor = 'danger';
                                    }
                                    if ($item->payment_status == 'Lunas') {
                                        $payColor = 'success';
                                    }
                                    if ($item->payment_status == 'Beli') {
                                        $payColor = 'info text-dark';
                                    }
                                @endphp
                                <span class="badge border border-{{ $payColor }} text-{{ $payColor }} bg-light">
                                    {{ $item->payment_status }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $badgeColor = 'secondary';
                                    if ($item->status == 'Submitted') {
                                        $badgeColor = 'warning text-dark';
                                    }
                                    if ($item->status == 'Approved') {
                                        $badgeColor = 'primary';
                                    }
                                    if ($item->status == 'Rejected') {
                                        $badgeColor = 'danger';
                                    }
                                    if ($item->status == 'Selesai') {
                                        $badgeColor = 'success';
                                    }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">{{ $item->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('po.show', $item->id) }}" class="btn btn-sm btn-outline-info">Detail /
                                    Proses</a>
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
            $('#poTable').DataTable({
                "order": [
                    [1, "desc"]
                ] // Urutkan dari tanggal terbaru
            });
        });
    </script>
@endpush
