@extends('layouts.app')
@section('title', 'Buat Outbound Baru')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Buat Pengiriman Barang (Outbound)</h3>
        <a href="{{ route('outbound.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i>
            Kembali</a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('outbound.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold py-3">Informasi Pengiriman</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">No. Outbound (Auto)</label>
                        <input type="text" class="form-control bg-light" value="{{ $outboundNumber }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Kirim <span class="text-danger">*</span></label>
                        <input type="date" name="shipping_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" name="recipient_name" class="form-control" required
                            placeholder="Contoh: PT ABC / Bapak Budi">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Driver / Armada Internal</label>
                        <input type="text" name="driver_name" class="form-control" placeholder="Nama Supir (Opsional)">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Alamat Lengkap Pengiriman <span class="text-danger">*</span></label>
                        <textarea name="shipping_address" class="form-control" rows="2" required
                            placeholder="Tulis alamat detail pengiriman..."></textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="Instruksi khusus pengiriman...">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span>Daftar Barang</span>
                <button type="button" class="btn btn-sm btn-success" onclick="addRow()"><i class="fas fa-plus"></i> Tambah
                    Baris</button>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0" id="itemTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="50%">Pilih Produk / SKU</th>
                            <th width="20%">Sisa Stok Tersedia</th>
                            <th width="20%">Qty Diminta <span class="text-danger">*</span></th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td>
                                <select name="products[]" class="form-select product-select" required
                                    onchange="updateStock(this)">
                                    <option value="">-- Ketik Produk / SKU --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" data-stock="{{ $product->total_stock }}">
                                            {{ $product->sku }} - {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control bg-light stock-display" readonly placeholder="0">
                            </td>
                            <td>
                                <input type="number" name="qty[]" class="form-control qty-input" required min="1"
                                    placeholder="Masukkan Qty">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)" disabled><i
                                        class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary px-5 py-2 shadow"><i class="fas fa-save"></i> Simpan & Lanjut ke
                Picking</button>
        </div>
    </form>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            initSelect2();
        });

        // Fungsi khusus untuk mengaktifkan Select2
        function initSelect2() {
            $('.product-select').select2({
                theme: 'bootstrap-5',
                placeholder: "-- Ketik Nama Barang / SKU --",
                width: '100%',
                allowClear: true
            });
        }

        function updateStock(selectElement) {
            let selectedOption = selectElement.options[selectElement.selectedIndex];
            let stock = selectedOption.getAttribute('data-stock') || 0;

            let row = selectElement.closest('tr');
            let stockDisplay = row.querySelector('.stock-display');
            let qtyInput = row.querySelector('.qty-input');

            stockDisplay.value = stock;
            qtyInput.max = stock; // Batasi input Qty maksimal sejumlah stok
        }

        function addRow() {
            $('.product-select').select2('destroy');

            let tableBody = document.getElementById('tableBody');
            let firstRow = tableBody.firstElementChild;
            let newRow = firstRow.cloneNode(true);

            // Reset nilai input di baris baru
            newRow.querySelector('.product-select').value = "";
            newRow.querySelector('.stock-display').value = "";
            newRow.querySelector('.qty-input').value = "";
            newRow.querySelector('.qty-input').removeAttribute('max');

            // Aktifkan tombol hapus di baris baru
            newRow.querySelector('.btn-danger').disabled = false;

            tableBody.appendChild(newRow);

            initSelect2();
        }

        function removeRow(button) {
            let row = button.closest('tr');
            let tableBody = document.getElementById('tableBody');

            if (tableBody.children.length > 1) {
                $(row).find('.product-select').select2('destroy');
                row.remove();
            }
        }
    </script>
@endsection