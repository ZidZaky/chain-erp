@extends('layouts.app')
@section('title', 'Buat Purchase Order')

@section('content')
    <div class="mb-4">
        <h3>Buat Purchase Order (PO) Baru</h3>
    </div>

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
                        <input type="date" name="order_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Estimasi Tiba (Opsional)</label>
                        <input type="date" name="expected_delivery_date" class="form-control">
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
                                                required>
                                            <span class="input-group-text unit-label">{{ $autoMat['unit_symbol'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="number" name="price_per_unit[]" class="form-control price-input"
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
                                    <select name="material_id[]" class="form-select select-material" required>
                                        <option value="">-- Pilih Material --</option>
                                        @foreach ($materials as $mat)
                                            <option value="{{ $mat->id }}" data-unit="{{ $mat->unit->symbol ?? '' }}"
                                                data-price="{{ $mat->purchase_price }}">
                                                {{ $mat->sku }} - {{ $mat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="qty_ordered[]"
                                            class="form-control qty-input" required>
                                        <span class="input-group-text unit-label">UoM</span>
                                    </div>
                                </td>
                                <td>
                                    <input type="number" name="price_per_unit[]" class="form-control price-input" required>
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
            const materials = @json($materials);

            function calculateTotal() {
                let grandTotal = 0;
                $('#poDetailsTable tbody tr').each(function() {
                    let qty = parseFloat($(this).find('.qty-input').val()) || 0;
                    let price = parseFloat($(this).find('.price-input').val()) || 0;
                    let subtotal = qty * price;

                    // Format rupiah untuk tampilan
                    $(this).find('.subtotal-display').val(subtotal.toLocaleString('id-ID'));
                    grandTotal += subtotal;
                });
                $('#grandTotal').text(grandTotal.toLocaleString('id-ID'));
            }

            // Jalankan kalkulasi setiap ada ketikan di qty atau price
            $(document).on('input', '.qty-input, .price-input', calculateTotal);

            $('#addRow').click(function() {
                let options = '<option value="">-- Pilih Material --</option>';
                materials.forEach(function(mat) {
                    let unitSymbol = mat.unit ? mat.unit.symbol : '-';
                    // Disini Javascript akan memanggil purchase_price dari database
                    options +=
                        `<option value="${mat.id}" data-unit="${unitSymbol}" data-price="${mat.purchase_price}">${mat.sku} - ${mat.name}</option>`;
                });

                let newRow = `
                <tr>
                    <td><select name="material_id[]" class="form-select select-material" required>${options}</select></td>
                    <td>
                        <div class="input-group">
                            <input type="number" step="0.01" name="qty_ordered[]" class="form-control qty-input" required>
                            <span class="input-group-text unit-label">UoM</span>
                        </div>
                    </td>
                    <td><input type="number" name="price_per_unit[]" class="form-control price-input" required></td>
                    <td><input type="text" class="form-control subtotal-display bg-light" readonly value="0"></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button></td>
                </tr>
            `;
                $('#poDetailsTable tbody').append(newRow);
                updateRemoveButtons();
            });

            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
                calculateTotal(); // Rekalkulasi saat dihapus
                updateRemoveButtons();
            });

            // TRIGGER KETIKA MEMILIH MATERIAL DARI DROPDOWN
            $(document).on('change', '.select-material', function() {
                let unit = $(this).find(':selected').data('unit');
                let price = $(this).find(':selected').data('price'); // Ambil harga

                $(this).closest('tr').find('.unit-label').text(unit || 'UoM');
                $(this).closest('tr').find('.price-input').val(price || 0); // Setel otomatis input harga

                calculateTotal(); // Langsung hitung ulang totalnya
            });

            function updateRemoveButtons() {
                let rowCount = $('#poDetailsTable tbody tr').length;
                $('.remove-row').prop('disabled', rowCount === 1);
            }
        });
    </script>
@endpush
