@extends('layouts.app')
@section('title', 'Penerimaan Barang (Inbound)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Penerimaan Barang (Inbound)</h3>
    </div>
    @include('components.auth-messages')

    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body">
            <form action="{{ route('inbound.store') }}" method="POST" class="row g-3 align-items-center">
                @csrf
                <div class="col-auto">
                    <label class="fw-bold">Sumber:</label>
                </div>
                <div class="col-md-3">
                    <select name="reference_type" id="ref_type" class="form-select" required>
                        <option value="Surat Jalan">Manifest / Surat Jalan Eksternal</option>
                        <option value="Work Order">Work Order (SPK) Internal</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="source_id" id="source_id" class="form-select select2" required>
                        <option value="">-- Cari Nomor Dokumen --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success fw-bold"><i class="fas fa-box-open"></i> Terima
                        Barang</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4 bg-white">
            <table id="inboundTable" class="table table-hover align-middle w-100 bg-white" style="background-color: #ffffff !important;">
                <thead class="bg-white border-bottom text-dark">
                    <tr>
                        <th class="bg-white text-dark">No. Dokumen</th>
                        <th class="bg-white text-dark">Tipe</th>
                        <th class="bg-white text-dark">Rincian Isi (PO / Produk)</th>
                        <th class="text-center bg-white text-dark">Status QC</th>
                        <th class="bg-white text-dark">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach ($inbounds as $item)
                        <tr class="bg-white">
                            <td class="bg-white text-dark">
                                <span class="fw-bold fs-6 text-primary">{{ $item->reference_number }}</span><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->received_date)->format('d M Y') }}</small>
                            </td>
                            <td class="bg-white">
                                <span class="badge {{ $item->reference_type === 'Surat Jalan' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                    {{ $item->reference_type }}
                                </span>
                            </td>
                            <td class="bg-white text-dark">
                                @if ($item->reference_type === 'Surat Jalan' && $item->surat_jalan)
                                    <div class="d-flex flex-column gap-1 mt-1">
                                        @foreach ($item->surat_jalan->purchaseOrders as $po)
                                            <span class="badge border border-primary text-primary bg-light text-start" style="width: fit-content;">
                                                <i class="fas fa-file-invoice"></i> {{ $po->po_number }} ({{ $po->details->sum('qty_ordered') }} Items)
                                            </span>
                                        @endforeach
                                    </div>
                                @elseif($item->reference_type === 'Work Order' && $item->work_order)
                                    <strong>{{ $item->work_order->product->name ?? '-' }}</strong><br>
                                    <small class="text-muted">Target: {{ number_format($item->work_order->qty_target, 0) }} Unit</small>
                                @endif
                            </td>
                            <td class="text-center bg-white">
                                @if ($item->status == 'Pending QC')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Pending QC</span>
                                @else
                                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                                @endif
                            </td>
                            <td class="bg-white">
                                <a href="{{ route('inbound.show', $item->id) }}" class="btn btn-sm {{ $item->status == 'Pending QC' ? 'btn-primary' : 'btn-outline-primary' }}">
                                    <i class="fas {{ $item->status == 'Pending QC' ? 'fa-clipboard-check' : 'fa-eye' }}"></i>
                                    {{ $item->status == 'Pending QC' ? 'Lakukan QC' : 'Lihat Hasil' }}
                                </a>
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
            if ($.fn.dataTable.isDataTable('#inboundTable')) {
                $('#inboundTable').DataTable().destroy();
            }

            $('#inboundTable').DataTable({
                "order": [
                    [0, "desc"]
                ]
            });

            $('#ref_type').on('change', function() {
                let type = $(this).val();
                let $sourceSelect = $('#source_id');

                $sourceSelect.html('<option value="">Loading...</option>');

                $.ajax({
                    url: "{{ route('inbound.getReference') }}",
                    type: "GET",
                    data: {
                        type: type
                    },
                    success: function(data) {
                        let options = '<option value="">-- Pilih Dokumen --</option>';

                        data.forEach(function(item) {
                            if (type === 'Surat Jalan') {
                                options +=
                                    `<option value="${item.id}">${item.sj_number} - Supir: ${item.driver_name} (${item.purchase_orders.length} PO)</option>`;
                            } else {
                                let productName = item.product ? item.product.name : 'Unknown Product';
                                options +=
                                    `<option value="${item.id}">${item.wo_number} (${productName})</option>`;
                            }
                        });

                        $sourceSelect.html(options);
                    },
                    error: function(xhr) {
                        $sourceSelect.html('<option value="">Gagal mengambil data</option>');
                    }
                });
            });

            $('#ref_type').trigger('change');
        });
    </script>
@endpush
