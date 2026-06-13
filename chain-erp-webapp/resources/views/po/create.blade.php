@extends('layouts.app')
@section('title', 'Buat Purchase Order')

@section('content')
    <div class="mb-4">
        <h3>Buat Purchase Order (PO) Baru</h3>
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

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('po.store') }}" method="POST">
                @csrf

                <div class="row mb-4 bg-light p-3 rounded">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Pilih Supplier</label>
                        <select name="supplier_id" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->code }} - {{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Tanggal Order</label>
                        <input type="date" name="order_date" class="form-control" value="{{ date('Y-m-d') }}"
                            min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Estimasi Tiba (Opsional)</label>
                        <input type="date" name="expected_delivery_date" min="{{ date('Y-m-d') }}" class="form-control">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Tipe Pembayaran</label>
                        <select name="payment_status" class="form-select" required>
                            <option value="Hutang">Hutang (Tempo)</option>
                            <option value="Lunas">Lunas (Transfer)</option>
                            <option value="Beli">Beli (Cash Langsung)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-bold">Catatan untuk Supplier</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <h5 class="mb-3">Daftar Material yang Dipesan</h5>
                <table class="table table-bordered" id="poDetailsTable">
                    <thead class="table-secondary">
                        <tr>
                            <th width="35%">Material</th>
                            <th width="15%">Qty</th>
                            <th width="20%">Harga Satuan (Rp)</th>
                            <th width="20%">Subtotal (Rp)</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($autoMaterials) && count($autoMaterials) > 0)
                            @foreach ($autoMaterials as $autoMat)
                                <tr>
                                    <td>
                                        <select name="material_id[]" class="form-select select-material" required>
                                            <option value="{{ $autoMat['id'] }}" data-unit="{{ $autoMat['unit_symbol'] }}"
                                                data-price="{{ $autoMat['purchase_price'] }}" selected>
                                                {{ $autoMat['sku'] }} - {{ $autoMat['name'] }}
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="qty_ordered[]"
                                                class="form-control qty-input" value="{{ $autoMat['qty_needed'] }}"
                                                min="0.01" required>
                                            <span class="input-group-text unit-label">{{ $autoMat['unit_symbol'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" step="any" name="price_per_unit[]"
                                            class="form-control price-input" min="0"
                                            value="{{ $autoMat['purchase_price'] }}" required>
                                    </td>
                                    <td>
                                        @php $sub = $autoMat['qty_needed'] * $autoMat['purchase_price']; @endphp
                                        <input type="text" class="form-control subtotal-display bg-light" readonly
                                            value="{{ number_format($sub, 0, ',', '.') }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                            <script>
                                window.onload = function() {
                                    setTimeout(function() {
                                        $('.qty-input').first().trigger('input');
                                    }, 500);
                                };
                            </script>
                        @else
                            <tr>
                                <td>
                                    <!-- Tambahkan id "first-material-select" dan atribut disabled -->
                                    <select name="material_id[]" class="form-select select-material"
                                        id="first-material-select" required disabled>
                                        <option value="">-- Pilih Supplier Terlebih Dahulu --</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="qty_ordered[]"
                                            class="form-control qty-input" min="0.01" required disabled>
                                        <span class="input-group-text unit-label">UoM</span>
                                    </div>
                                </td>
                                <td>
                                    <input type="number" step="any" name="price_per_unit[]"
                                        class="form-control price-input" min="0" required readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal-display bg-light" readonly
                                        value="0">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-row" disabled>Hapus</button>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end fs-5">TOTAL ESTIMASI (Rp):</th>
                            <th colspan="2" class="fs-5 text-primary" id="grandTotal">0</th>
                        </tr>
                    </tfoot>
                </table>

                <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="addRow">+ Tambah Baris
                    Material</button>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('po.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Submit Draft PO</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Ambil data supplier dari controller (Lengkap dengan produknya)
            const suppliersData = @json($suppliers);
            let currentSupplierMaterials = []; // Menyimpan material milik supplier yg dipilih

            // Disable tombol tambah baris secara default
            $('#addRow').prop('disabled', true);

            // KETIKA SUPPLIER DIPILIH ATAU DIUBAH
            $('select[name="supplier_id"]').on('change', function() {
                let supplierId = $(this).val();
                currentSupplierMaterials = [];

                let options = '<option value="">-- Pilih Material --</option>';

                if (supplierId) {
                    // Cari supplier yang dipilih dari JSON
                    let selectedSupplier = suppliersData.find(s => s.id == supplierId);

                    // Jika supplier punya produk
                    if (selectedSupplier && selectedSupplier.products && selectedSupplier.products.length >
                        0) {
                        currentSupplierMaterials = selectedSupplier.products;

                        // Buat list option HTML
                        currentSupplierMaterials.forEach(function(mat) {
                            let unitSymbol = mat.unit ? mat.unit.symbol : '-';
                            options +=
                                `<option value="${mat.id}" data-unit="${unitSymbol}" data-price="${mat.purchase_price}">${mat.sku} - ${mat.name}</option>`;
                        });

                        // Buka kunci tombol & dropdown
                        $('#addRow').prop('disabled', false);
                        $('.select-material').prop('disabled', false);
                        $('.qty-input').prop('disabled', false);
                    } else {
                        options = '<option value="">-- Supplier ini tidak punya material --</option>';
                        $('#addRow').prop('disabled', true);
                    }
                } else {
                    options = '<option value="">-- Pilih Supplier Terlebih Dahulu --</option>';
                    $('#addRow').prop('disabled', true);
                    $('.select-material').prop('disabled', true);
                    $('.qty-input').prop('disabled', true);
                }

                // Update semua dropdown material yang ada di tabel
                $('.select-material').each(function() {
                    let currentVal = $(this).val(); // Simpan nilai yg sedang dipilih (jika ada)
                    $(this).html(options);

                    // Coba kembalikan nilai yang dipilih jika material tsb masih ada di supplier baru
                    if (currentVal && $(this).find(`option[value="${currentVal}"]`).length > 0) {
                        $(this).val(currentVal);
                    } else {
                        // Reset qty dan harga jika material terhapus
                        $(this).closest('tr').find('.qty-input').val('');
                        $(this).closest('tr').find('.price-input').val(0);
                        $(this).closest('tr').find('.unit-label').text('UoM');
                    }
                });

                calculateTotal();
            });

            // KETIKA TOMBOL TAMBAH BARIS DIKLIK
            $('#addRow').click(function() {
                let options = '<option value="">-- Pilih Material --</option>';
                currentSupplierMaterials.forEach(function(mat) {
                    let unitSymbol = mat.unit ? mat.unit.symbol : '-';
                    options +=
                        `<option value="${mat.id}" data-unit="${unitSymbol}" data-price="${mat.purchase_price}">${mat.sku} - ${mat.name}</option>`;
                });

                let newRow = `
            <tr>
                <td><select name="material_id[]" class="form-select select-material" required>${options}</select></td>
                <td>
                    <div class="input-group">
                        <input type="number" step="0.01" name="qty_ordered[]" class="form-control qty-input" min="0.01" required>
                        <span class="input-group-text unit-label">UoM</span>
                    </div>
                </td>
                <td><input type="number" step="any" name="price_per_unit[]" class="form-control price-input" min="0" required readonly></td>
                <td><input type="text" class="form-control subtotal-display bg-light" readonly value="0"></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button></td>
            </tr>
            `;
                $('#poDetailsTable tbody').append(newRow);
                updateRemoveButtons();
            });

            // FUNGSI HITUNG TOTAL
            function calculateTotal() {
                let grandTotal = 0;
                $('#poDetailsTable tbody tr').each(function() {
                    let qty = parseFloat($(this).find('.qty-input').val()) || 0;
                    let price = parseFloat($(this).find('.price-input').val()) || 0;
                    let subtotal = qty * price;

                    $(this).find('.subtotal-display').val(subtotal.toLocaleString('id-ID'));
                    grandTotal += subtotal;
                });
                $('#grandTotal').text(grandTotal.toLocaleString('id-ID'));
            }

            $(document).on('input', '.qty-input, .price-input', calculateTotal);

            // KETIKA MATERIAL DIPILIH, CEK DUPLIKAT LALU OTOMATIS ISI HARGA DAN SATUAN
            $(document).on('change', '.select-material', function() {
                let currentSelect = $(this);
                let currentVal = currentSelect.val();
                let isDuplicate = false;

                // 1. Cek Duplikasi (Bandingkan dengan dropdown lain yang BUKAN dropdown ini)
                if (currentVal && currentVal !== "") {
                    $('.select-material').not(this).each(function() {
                        if ($(this).val() === currentVal) {
                            isDuplicate = true;
                        }
                    });
                }

                // 2. Jika Duplikat, tampilkan alert dan reset dropdown ini
                if (isDuplicate) {
                    alert('Material ini sudah dipilih di baris lain! Silakan pilih material yang berbeda.');
                    currentSelect.val(''); // Kembalikan ke pilihan kosong
                    currentSelect.closest('tr').find('.unit-label').text('UoM');
                    currentSelect.closest('tr').find('.price-input').val(0);
                    calculateTotal();
                    return; // Hentikan fungsi di sini
                }

                // 3. Jika Tidak Duplikat, isi Harga dan UoM
                let unit = currentSelect.find(':selected').data('unit');
                let price = currentSelect.find(':selected').data('price');

                currentSelect.closest('tr').find('.unit-label').text(unit || 'UoM');
                currentSelect.closest('tr').find('.price-input').val(price || 0);

                calculateTotal();
            });

            // HAPUS BARIS
            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
                calculateTotal();
                updateRemoveButtons();
            });

            function updateRemoveButtons() {
                let rowCount = $('#poDetailsTable tbody tr').length;
                $('.remove-row').prop('disabled', rowCount === 1);
            }
        });
    </script>
@endpush
