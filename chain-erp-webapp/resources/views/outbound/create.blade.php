@extends('layouts.app')
@section('title', 'Buat Outbound Baru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Buat Pengiriman Barang (Outbound)</h3>
        <a href="{{ route('outbound.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i>
            Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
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
                        <input type="date" name="shipping_date" class="form-control" required
                            value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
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
                        <input type="text" name="notes" class="form-control"
                            placeholder="Instruksi khusus pengiriman...">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span>Daftar Barang</span>
                <button type="button" class="btn btn-sm btn-success shadow-sm" onclick="addRow()"><i
                        class="fas fa-plus"></i> Tambah Baris</button>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0" id="itemTable">
                    <thead class="bg-light">
                        <tr>
                            <th width="45%">Pilih Produk / SKU</th>
                            <th width="20%">Sisa Stok Tersedia</th>
                            <th width="25%">Qty Diminta <span class="text-danger">*</span></th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td>
                                <div class="input-group">
                                    <input type="hidden" name="products[]" class="product-id" required>
                                    <input type="text" class="form-control product-display bg-white" readonly required
                                        placeholder="Klik tombol Cari ->">
                                    <button class="btn btn-primary" type="button" onclick="openProductModal(this)">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </td>
                            <td>
                                <input type="text" class="form-control bg-light stock-display fw-bold" readonly
                                    placeholder="0">
                            </td>
                            <td>
                                <input type="number" name="qty[]" class="form-control qty-input border-primary" required
                                    min="1" placeholder="Masukkan Qty">
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)" disabled>
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary px-5 py-2 shadow"><i class="fas fa-save"></i> Simpan Draft &
                Lanjut
                Picking</button>
        </div>
    </form>

    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fas fa-box-open me-2"></i> Cari Data Barang</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="p-3 bg-light border-bottom sticky-top">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                            <input type="text" id="searchProductInput" class="form-control border-start-0"
                                placeholder="Ketik SKU atau Nama Barang untuk mencari cepat..."
                                onkeyup="filterProducts()">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="modalProductTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">SKU</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Total Stok</th>
                                    <th class="text-center pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr class="product-row">
                                        <td class="ps-3 sku-cell"><strong>{{ $product->sku }}</strong></td>
                                        <td class="name-cell">{{ $product->name }}</td>
                                        <td class="text-center"><span
                                                class="badge bg-info text-dark fs-6">{{ $product->total_stock }}</span>
                                        </td>
                                        <td class="text-center pe-3">
                                            <button type="button" class="btn btn-sm btn-outline-success px-3"
                                                onclick="selectProduct('{{ $product->id }}', '{{ $product->sku }}', '{{ $product->name }}', {{ $product->total_stock }})">
                                                <i class="fas fa-check"></i> Pilih
                                            </button>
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

    <script>
        let activeRow = null;

        function openProductModal(button) {
            activeRow = button.closest('tr');

            document.getElementById('searchProductInput').value = '';
            filterProducts();

            var myModal = new bootstrap.Modal(document.getElementById('productModal'));
            myModal.show();
        }

        function selectProduct(id, sku, name, stock) {
            if (activeRow) {
                activeRow.querySelector('.product-id').value = id;

                activeRow.querySelector('.product-display').value = sku + ' - ' + name;

                activeRow.querySelector('.stock-display').value = stock;

                let qtyInput = activeRow.querySelector('.qty-input');
                qtyInput.max = stock;
                qtyInput.value = '';
            }

            var myModalEl = document.getElementById('productModal');
            var modal = bootstrap.Modal.getInstance(myModalEl);
            modal.hide();
        }

        function filterProducts() {
            let input = document.getElementById('searchProductInput').value.toLowerCase();
            let rows = document.querySelectorAll('.product-row');

            rows.forEach(row => {
                let sku = row.querySelector('.sku-cell').innerText.toLowerCase();
                let name = row.querySelector('.name-cell').innerText.toLowerCase();

                if (sku.includes(input) || name.includes(input)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function addRow() {
            let tableBody = document.getElementById('tableBody');
            let firstRow = tableBody.firstElementChild;
            let newRow = firstRow.cloneNode(true);

            newRow.querySelector('.product-id').value = "";
            newRow.querySelector('.product-display').value = "";
            newRow.querySelector('.stock-display').value = "";
            newRow.querySelector('.qty-input').value = "";
            newRow.querySelector('.qty-input').removeAttribute('max');
            newRow.querySelector('.btn-danger').disabled = false;

            tableBody.appendChild(newRow);
        }

        function removeRow(button) {
            let row = button.closest('tr');
            let tableBody = document.getElementById('tableBody');

            if (tableBody.children.length > 1) {
                row.remove();
            }
        }
    </script>
@endsection
