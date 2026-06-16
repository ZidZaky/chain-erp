@extends('layouts.app')
@section('title', 'Penerimaan Barang (Inbound)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Penerimaan Barang (Inbound)</h2>
    </div>
    @include('components.auth-messages')

    <ul class="nav nav-tabs mb-4" id="inboundTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-bold px-4" id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier-pane" type="button" role="tab" aria-selected="true">
                <i class="fas fa-truck text-primary me-1"></i> Eksternal (Dari Supplier)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-bold px-4" id="produksi-tab" data-bs-toggle="tab" data-bs-target="#produksi-pane" type="button" role="tab" aria-selected="false">
                <i class="fas fa-industry text-warning me-1"></i> Internal (Dari Produksi Pabrik)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="inboundTabContent">
        <div class="tab-pane fade show active" id="supplier-pane" role="tabpanel" tabindex="0">

            <div class="card shadow-sm border-0 mb-4 border-start border-primary border-4" style="background-color: #f8fbff;">
                <div class="card-body p-4">
                    <form action="{{ route('inbound.store') }}" method="POST" class="row g-3 align-items-center">
                        @csrf
                        <input type="hidden" name="reference_type" value="Surat Jalan">
                        <div class="col-md-5">
                            <label class="fw-bold text-primary mb-2"><i class="fas fa-search"></i> Cari Dokumen Penerimaan (Manifest):</label>
                            <select name="source_id" id="source_id_supplier" class="form-select select2" required>
                                <option value="">-- Loading Dokumen --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold text-primary mb-2"><i class="fas fa-calendar-alt"></i> Tanggal Terima:</label>
                            <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end mt-4">
                            <button type="submit" class="btn btn-primary fw-bold w-100 py-2 shadow-sm">
                                <i class="fas fa-box-open me-1"></i> Terima Barang Eksternal
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3 border-0">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-list-ul me-1"></i> Daftar Kedatangan Barang Eksternal (Supplier)</h6>
                </div>
                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table id="tableSupplier" class="table table-hover align-middle w-100 mb-0 bg-white">
                            <thead>
                                <tr>
                                    <th class="bg-primary text-white border-0 ps-4">No. Dokumen Penerimaan</th>
                                    <th class="bg-primary text-white border-0">Rincian Purchase Order (PO)</th>
                                    <th class="bg-primary text-white border-0 text-center">Status QC</th>
                                    <th class="bg-primary text-white border-0 text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @foreach ($inboundsSupplier as $item)
                                    <tr class="bg-white">
                                        <td class="ps-4 bg-white text-dark border-bottom">
                                            <span class="fw-bold fs-6 text-primary">{{ $item->reference_number }}</span><br>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->received_date)->format('d M Y') }}</small>
                                        </td>
                                        <td class="bg-white text-dark border-bottom">
                                            @if ($item->surat_jalan && $item->surat_jalan->details)
                                                <div class="d-flex flex-column gap-1 mt-1">
                                                    @php
                                                        // PERBAIKAN: Ambil PO unik dari relasi 'details'
                                                        $uniquePos = $item->surat_jalan->details->map(function($d) { return $d->purchaseOrder; })->filter()->unique('id');
                                                    @endphp
                                                    @foreach ($uniquePos as $po)
                                                        <span class="badge border border-primary text-primary bg-light text-start" style="width: fit-content;">
                                                            <i class="fas fa-file-invoice"></i> {{ $po->po_number }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center bg-white border-bottom">
                                            @if ($item->status == 'Pending QC')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Pending QC</span>
                                            @else
                                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                                            @endif
                                        </td>
                                        <td class="text-center bg-white pe-4 border-bottom">
                                            <a href="{{ route('inbound.show', $item->id) }}" class="btn btn-sm {{ $item->status == 'Pending QC' ? 'btn-primary shadow-sm' : 'btn-outline-primary' }}">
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
            </div>
        </div>

        <div class="tab-pane fade" id="produksi-pane" role="tabpanel" tabindex="0">

            <div class="card shadow-sm border-0 mb-4 border-start border-warning border-4" style="background-color: #fffdf8;">
                <div class="card-body p-4">
                    <form action="{{ route('inbound.store') }}" method="POST" class="row g-3 align-items-center">
                        @csrf
                        <input type="hidden" name="reference_type" value="Work Order">
                        <div class="col-md-5">
                            <label class="fw-bold text-dark mb-2"><i class="fas fa-search"></i> Cari Work Order (SPK Pabrik):</label>
                            <select name="source_id" id="source_id_production" class="form-select select2" required>
                                <option value="">-- Loading Dokumen --</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold text-dark mb-2"><i class="fas fa-calendar-alt"></i> Tanggal Serah Terima:</label>
                            <input type="date" name="received_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-end mt-4">
                            <button type="submit" class="btn btn-warning text-dark fw-bold w-100 py-2 shadow-sm">
                                <i class="fas fa-industry me-1"></i> Terima Barang Produksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning py-3 border-0">
                    <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ul me-1"></i> Daftar Kedatangan Barang Internal (Pabrik)</h6>
                </div>
                <div class="card-body p-0 bg-white">
                    <div class="table-responsive">
                        <table id="tableProduksi" class="table table-hover align-middle w-100 mb-0 bg-white">
                            <thead>
                                <tr>
                                    <th class="bg-warning text-dark border-0 ps-4">No. Work Order (SPK)</th>
                                    <th class="bg-warning text-dark border-0">Nama Barang Jadi (Finished Good)</th>
                                    <th class="bg-warning text-dark border-0 text-center">Status QC</th>
                                    <th class="bg-warning text-dark border-0 text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @foreach ($inboundsProduction as $item)
                                    <tr class="bg-white">
                                        <td class="ps-4 bg-white text-dark border-bottom">
                                            <span class="fw-bold fs-6 text-dark">{{ $item->reference_number }}</span><br>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->received_date)->format('d M Y') }}</small>
                                        </td>
                                        <td class="bg-white text-dark border-bottom">
                                            @if($item->work_order)
                                                <strong>{{ $item->work_order->product->name ?? '-' }}</strong><br>
                                                <small class="text-muted">Target Serah Terima: {{ number_format($item->work_order->qty_target, 0) }} Unit</small>
                                            @endif
                                        </td>
                                        <td class="text-center bg-white border-bottom">
                                            @if ($item->status == 'Pending QC')
                                                <span class="badge bg-secondary"><i class="fas fa-hourglass-half"></i> Pending QC</span>
                                            @else
                                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                                            @endif
                                        </td>
                                        <td class="text-center bg-white pe-4 border-bottom">
                                            <a href="{{ route('inbound.show', $item->id) }}" class="btn btn-sm {{ $item->status == 'Pending QC' ? 'btn-warning text-dark shadow-sm' : 'btn-outline-dark' }}">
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
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function loadReferences(type, selectId) {
            let $sourceSelect = $('#' + selectId);
            $sourceSelect.html('<option value="">Sedang memuat data...</option>');

            $.ajax({
                url: "{{ route('inbound.getReference') }}",
                type: "GET",
                data: { type: type },
                success: function(data) {
                    let options = '<option value="">-- Pilih Dokumen --</option>';

                    data.forEach(function(item) {
                        if (type === 'Surat Jalan') {
                            // PERBAIKAN: Hitung PO dari relasi 'details' yang baru
                            let poCount = item.details ? new Set(item.details.map(d => d.purchase_order_id)).size : 0;
                            options += `<option value="${item.id}">${item.sj_number} - Supir: ${item.driver_name} (${poCount} PO)</option>`;
                        } else {
                            let productName = item.product ? item.product.name : 'Unknown Product';
                            options += `<option value="${item.id}">${item.wo_number} (${productName})</option>`;
                        }
                    });

                    $sourceSelect.html(options);
                },
                error: function(xhr) {
                    $sourceSelect.html('<option value="">Gagal mengambil data dari server</option>');
                }
            });
        }

        $(document).ready(function() {
            if ($.fn.dataTable.isDataTable('#tableSupplier')) {
                $('#tableSupplier').DataTable().destroy();
            }
            if ($.fn.dataTable.isDataTable('#tableProduksi')) {
                $('#tableProduksi').DataTable().destroy();
            }

            $('#tableSupplier').DataTable({ "order": [[0, "desc"]] });
            $('#tableProduksi').DataTable({ "order": [[0, "desc"]] });

            loadReferences('Surat Jalan', 'source_id_supplier');
            loadReferences('Work Order', 'source_id_production');
        });
    </script>
@endpush
