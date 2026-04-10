@extends('layouts.app')
@section('title', 'Penerimaan Barang (Inbound)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Penerimaan Barang (Inbound)</h3>
        {{-- <a href="{{ route('inbound.create') }}" class="btn btn-primary">+ Catat Inbound Manual</a> --}}
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body">
            <form action="{{ route('inbound.store') }}" method="POST" class="row g-3 align-items-center">
                @csrf
                <div class="col-auto">
                    <label class="fw-bold">Tarik dari Sumber:</label>
                </div>
                <div class="col-md-2">
                    <select name="reference_type" id="ref_type" class="form-select" required>
                        <option value="Purchase Order">Purchase Order (PO)</option>
                        <option value="Work Order">Work Order (SPK)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="source_id" id="source_id" class="form-select select2" required>
                        <option value="">-- Cari Nomor Dokumen --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success fw-bold">Konfirmasi Kedatangan 📥</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="inboundTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>No. Referensi</th>
                        <th>Tipe</th>
                        <th>Produk</th>
                        <th>Qty Datang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inbounds as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->reference_number }}</span></td>
                            <td>{{ $item->reference_type }}</td>
                            <td>{{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->expected_qty }}</td>
                            <td>
                                @if($item->status == 'Pending QC')
                                    <span class="badge bg-warning text-dark">Pending QC</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'Pending QC')
                                    <a href="{{ route('inbound.show', $item->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="fas fa-search"></i> QC & Put-away
                                    </a>
                                @else
                                    <a href="{{ route('inbound.show', $item->id) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i> Cek Detail
                                    </a>

                                    <a href="{{ route('product.print_label', $item->product_id) }}" class="btn btn-sm btn-secondary"
                                        target="_blank">
                                        <i class="fas fa-qrcode"></i> Cetak QR
                                    </a>
                                @endif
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
        $(document).ready(function () {
            if ($.fn.dataTable.isDataTable('#inboundTable')) {
                $('#inboundTable').DataTable().destroy();
            }

            let table = $('#inboundTable').DataTable({
                "order": [[0, "desc"]],
                "retrieve": true
            });

            $('#ref_type').on('change', function () {
                let type = $(this).val();
                let $sourceSelect = $('#source_id');

                $sourceSelect.html('<option value="">Loading...</option>');

                $.ajax({
                    url: "{{ route('inbound.getReference') }}",
                    type: "GET",
                    data: { type: type },
                    success: function (data) {
                        let options = '<option value="">-- Pilih Nomor --</option>';

                        data.forEach(function (item) {
                            let num = (type === 'Purchase Order') ? item.po_number : item.wo_number;
                            let productName = '';

                            if (type === 'Purchase Order') {
                                productName = (item.details && item.details.length > 0)
                                    ? item.details[0].material.name
                                    : 'No Items';
                            } else {
                                productName = item.product ? item.product.name : 'Unknown Product';
                            }

                            options += `<option value="${item.id}">${num} (${productName})</option>`;
                        });

                        $sourceSelect.html(options);
                    },
                    error: function (xhr) {
                        console.error("Error fetching data:", xhr.responseText);
                        $sourceSelect.html('<option value="">Gagal mengambil data</option>');
                    }
                });
            });

            $('#ref_type').trigger('change');
        });
    </script>
@endpush