@extends('layouts.app')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="mb-4">Buat Surat Jalan (Manifest Rute Pengiriman)</h4>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('surat_jalan.store') }}" method="POST">
                @csrf
                <div class="row mb-4 bg-light p-3 rounded">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Tanggal Kirim</label>
                        <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Nama Supir</label>
                        <input type="text" name="driver_name" class="form-control" placeholder="Cth: Budi Santoso"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                        <input type="text" name="license_plate" class="form-control" placeholder="Cth: L 1234 AB"
                            required>
                    </div>
                </div>

                <hr>
                <h5 class="mb-3">Daftar PO yang Akan Diambil (Rute)</h5>

                <!-- Area Pemilihan PO -->
                <div class="row mb-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label text-muted">Pilih Purchase Order yang Siap Jalan</label>
                        <select id="po_selector" class="form-select">
                            <option value="">-- Pilih PO untuk ditambahkan ke manifest --</option>
                            @foreach ($availablePos as $po)
                                <!-- Simpan data detail di atribut HTML agar bisa dibaca JS -->
                                <option value="{{ $po->id }}" data-ponumber="{{ $po->po_number }}"
                                    data-supplier="{{ $po->supplier->name ?? '-' }}"
                                    data-items="{{ $po->details->map(function ($d) {return $d->material->name . ' (' . $d->qty_ordered . ' ' . ($d->material->unit->symbol ?? '') . ')';})->implode(', ') }}">
                                    {{ $po->po_number }} - {{ $po->supplier->name ?? 'Unknown' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" id="btnAddPo" class="btn btn-outline-primary w-100">+ Tambahkan ke
                            Rute</button>
                    </div>
                </div>

                <!-- Tabel Keranjang PO -->
                <table class="table table-bordered mt-3" id="manifestTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="20%">No. PO</th>
                            <th width="25%">Tujuan Supplier</th>
                            <th width="45%">Rincian Barang</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Baris akan ditambahkan lewat JavaScript -->
                        <tr id="emptyRow">
                            <td colspan="4" class="text-center text-muted">Belum ada PO yang dimasukkan ke dalam manifest
                                rute ini.</td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('surat_jalan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" id="btnSubmit" disabled>Simpan &
                        Berangkatkan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let addedPoIds = []; // Melacak PO yang sudah dimasukkan

            $('#btnAddPo').click(function() {
                let selectedOption = $('#po_selector').find(':selected');
                let poId = selectedOption.val();

                if (!poId) {
                    alert('Pilih PO terlebih dahulu!');
                    return;
                }

                if (addedPoIds.includes(poId)) {
                    alert('PO ini sudah ada di dalam manifest!');
                    return;
                }

                let poNumber = selectedOption.data('ponumber');
                let supplier = selectedOption.data('supplier');
                let items = selectedOption.data('items');

                // Hapus baris kosong jika ada
                $('#emptyRow').remove();

                // Buat baris baru beserta hidden input name="po_ids[]"
                let newRow = `
            <tr id="row-${poId}">
                <td class="fw-bold">
                    ${poNumber}
                    <input type="hidden" name="po_ids[]" value="${poId}">
                </td>
                <td><span class="badge bg-info text-dark"><i class="bi bi-geo-alt-fill"></i> ${supplier}</span></td>
                <td class="small text-muted">${items}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger btn-remove" data-id="${poId}"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        `;

                $('#manifestTable tbody').append(newRow);
                addedPoIds.push(poId);

                // Aktifkan tombol submit
                $('#btnSubmit').prop('disabled', false);

                // Reset pilihan dropdown
                $('#po_selector').val('');
            });

            // Menghapus baris dari tabel
            $(document).on('click', '.btn-remove', function() {
                let poId = $(this).data('id');

                // Hapus dari array
                addedPoIds = addedPoIds.filter(id => id != poId);

                // Hapus baris HTML
                $(`#row-${poId}`).remove();

                // Jika kosong, kembalikan tulisan emptyRow dan matikan tombol submit
                if (addedPoIds.length === 0) {
                    $('#manifestTable tbody').append(`
                <tr id="emptyRow">
                    <td colspan="4" class="text-center text-muted">Belum ada PO yang dimasukkan ke dalam manifest rute ini.</td>
                </tr>
            `);
                    $('#btnSubmit').prop('disabled', true);
                }
            });
        });
    </script>
@endpush
