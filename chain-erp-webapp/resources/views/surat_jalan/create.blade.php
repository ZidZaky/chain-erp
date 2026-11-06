@extends('layouts.app')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="mb-4">Buat Dokumen Penerimaan Barang (Manifest)</h4>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger fw-bold shadow-sm alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form action="{{ route('surat_jalan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-4 bg-light p-3 rounded">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Tanggal Kirim/Terima</label>
                        <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Nama Supir / Pengirim</label>
                        <input type="text" name="driver_name" class="form-control" placeholder="Cth: Budi Santoso"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                        <input type="text" name="license_plate" class="form-control" placeholder="Cth: L 1234 AB"
                            required>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label class="form-label fw-bold">Bukti Foto Surat Jalan / Pengiriman</label>
                        <input type="file" name="bukti_foto" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                        <small class="text-muted">Opsional. Format: JPEG, PNG, JPG, WEBP (Maksimal 5MB).</small>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Pilih Dokumen PO & Input Barang Diterima</h5>

                <div class="row mb-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label text-muted">Pilih Purchase Order (Status: Approved / Parsial)</label>
                        <select id="po_selector" class="form-select">
                            <option value="">-- Pilih PO --</option>
                            @foreach ($availablePos as $po)
                                <option value="{{ $po->id }}">{{ $po->po_number }} -
                                    {{ $po->supplier->name ?? 'Unknown' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" id="btnAddPo" class="btn btn-outline-primary w-100">+ Tambahkan</button>
                    </div>
                </div>

                <table class="table table-bordered mt-3" id="manifestTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="15%">No. PO</th>
                            <th width="35%">Nama Barang</th>
                            <th width="15%">Jumlah Order</th>
                            <th width="25%">Qty Diterima Saat Ini</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="emptyRow">
                            <td colspan="5" class="text-center text-muted">Belum ada data penerimaan.</td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('surat_jalan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-success px-4" id="btnSubmit" disabled>Simpan Dokumen
                        Penerimaan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Parsing data PO dari backend ke format JSON JavaScript
            const posData = @json($availablePos);
            let addedPoIds = [];

            $('#btnAddPo').click(function() {
                let poId = $('#po_selector').val();
                if (!poId) return alert('Pilih PO terlebih dahulu!');
                if (addedPoIds.includes(poId)) return alert('PO ini sudah ditambahkan!');

                let selectedPo = posData.find(p => p.id == poId);

                $('#emptyRow').remove();
                addedPoIds.push(poId);

                // Render setiap barang di dalam PO tersebut
                selectedPo.details.forEach(item => {
                    if (item.sisa_qty > 0) { // Hanya render barang yang masih ada sisa
                        let unit = item.material.unit ? item.material.unit.symbol : '';
                        let newRow = `
                        <tr class="row-po-${poId}">
                            <td class="fw-bold align-middle">${selectedPo.po_number}</td>
                            <td class="align-middle">${item.material.name}</td>
                            <td class="align-middle"><span class="badge bg-warning text-dark">${item.sisa_qty} ${unit}</span></td>
                            <td>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" max="${item.sisa_qty}" name="items[${poId}][${item.material_id}]" class="form-control form-control-sm" value="${item.sisa_qty}" required>
                                    <span class="input-group-text">${unit}</span>
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-sm btn-danger btn-remove" data-id="${poId}"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>`;
                        $('#manifestTable tbody').append(newRow);
                    }
                });

                $('#btnSubmit').prop('disabled', false);
                $('#po_selector').val('');
            });

            $(document).on('click', '.btn-remove', function() {
                let poId = $(this).data('id');
                addedPoIds = addedPoIds.filter(id => id != poId);
                $(`.row-po-${poId}`).remove(); // Hapus semua baris milik PO tersebut

                if (addedPoIds.length === 0) {
                    $('#manifestTable tbody').append(
                        `<tr id="emptyRow"><td colspan="5" class="text-center text-muted">Belum ada data penerimaan.</td></tr>`
                    );
                    $('#btnSubmit').prop('disabled', true);
                }
            });
        });
    </script>
@endpush
