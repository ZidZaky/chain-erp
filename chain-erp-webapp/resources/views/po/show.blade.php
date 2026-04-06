@extends('layouts.app')
@section('title', 'Detail Purchase Order')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail PO: <span class="text-primary">{{ $po->po_number }}</span></h3>
        <div>
            <a href="{{ route('po.index') }}" class="btn btn-secondary me-2">Kembali</a>

            <a href="{{ route('po.print', $po->id) }}" target="_blank" class="btn btn-outline-dark">
                <i class="bi bi-printer"></i> Cetak Dokumen
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title border-bottom pb-2">Informasi Supplier & Order</h5>
                    <p class="mb-1"><strong>Supplier:</strong> {{ $po->supplier->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Kontak:</strong> {{ $po->supplier->contact_person ?? '-' }}
                        ({{ $po->supplier->phone ?? '-' }})</p>
                    <hr>
                    <p class="mb-1"><strong>Tgl Order:</strong>
                        {{ \Carbon\Carbon::parse($po->order_date)->format('d F Y') }}</p>
                    <p class="mb-1"><strong>Est. Tiba:</strong>
                        {{ $po->expected_delivery_date ? \Carbon\Carbon::parse($po->expected_delivery_date)->format('d F Y') : '-' }}
                    </p>
                    <p class="mb-1"><strong>Catatan:</strong> {{ $po->notes ?? '-' }}</p>
                    <hr>
                    <p class="mb-1"><strong>Dibuat Oleh:</strong> {{ $po->userRequest->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Di-Approve Oleh:</strong> {{ $po->userApproved->name ?? 'Belum ada' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">

            <div class="card shadow-sm border-0 bg-light mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        Status Saat Ini:
                        <span
                            class="badge bg-{{ $po->status == 'Approved' ? 'primary' : ($po->status == 'Selesai' ? 'success' : 'warning text-dark') }} fs-6">
                            {{ $po->status }}
                        </span>
                    </h5>

                    @if ($po->status == 'Submitted' && in_array(auth()->user()->role, ['Manager', 'Admin']))
                        <form action="{{ route('po.approve', $po->id) }}" method="POST" class="m-0">
                            @csrf
                            <button name="action" value="reject" class="btn btn-danger me-2"
                                onclick="return confirm('Tolak PO ini?')">Tolak (Reject)</button>
                            <button name="action" value="approve" class="btn btn-success"
                                onclick="return confirm('Setujui PO ini?')">Setujui (Approve)</button>
                        </form>
                    @endif

                    @if ($po->status == 'Approved')
                        <form action="{{ route('po.completed', $po->id) }}" method="POST" class="m-0">
                            @csrf
                            <button class="btn btn-success"
                                onclick="return confirm('Tandai selesai? Pastikan barang sudah lewat Inbound & QC.')">
                                Tandai Selesai (Barang Diterima)
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>SKU</th>
                                <th>Nama Material</th>
                                <th class="text-end">Qty Order</th>
                                <th class="text-end">Harga Satuan (Rp)</th>
                                <th class="text-end">Subtotal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($po->details as $detail)
                                <tr>
                                    <td>{{ $detail->material->sku ?? '-' }}</td>
                                    <td>{{ $detail->material->name ?? '-' }}</td>
                                    <td class="text-end">{{ $detail->qty_ordered }}
                                        {{ $detail->material->unit->symbol ?? '' }}</td>
                                    <td class="text-end">{{ number_format($detail->price_per_unit, 0, ',', '.') }}</td>
                                    <td class="text-end fw-bold">{{ number_format($detail->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end fs-5">GRAND TOTAL:</th>
                                <th class="text-end fs-5 text-primary">Rp
                                    {{ number_format($po->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
