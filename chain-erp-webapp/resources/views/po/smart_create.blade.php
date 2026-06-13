@extends('layouts.app')
@section('title', 'Smart Procurement - Generate PO')

@section('content')
    <div class="mb-4">
        <h3>🤖 Smart Procurement (Auto-PO)</h3>
        <p class="text-muted">Sistem secara cerdas telah mengelompokkan bahan baku yang kurang ke Supplier yang paling
            optimal (menyediakan bahan terlengkap).</p>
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

    <form action="{{ route('po.smart_store') }}" method="POST">
        @csrf

        <div class="card shadow-sm border-0 mb-4 bg-light">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-0">Tanggal Order Global</label>
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="order_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- 1. LOOPING SUGGESTED PO --}}
        @foreach ($suggestedPOs as $index => $group)
            @php $sup = $group['supplier']; @endphp
            <div class="card shadow-sm border-primary mb-4 po-card">
                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-shop me-2"></i> PO #{{ $index + 1 }} - {{ $sup->name }}</h5>
                    <span class="badge bg-light text-primary">{{ count($group['items']) }} Item Material</span>
                </div>
                <div class="card-body p-0">

                    {{-- TAMBAHAN: FORM ESTIMASI TIBA, PEMBAYARAN, & CATATAN PER SUPPLIER --}}
                    <div class="row m-0 p-3 bg-white border-bottom">
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-primary mb-1"><i
                                    class="bi bi-calendar-check me-1"></i>Estimasi Tiba (Opsional)</label>
                            <input type="date" name="expected_delivery_date" class="form-control"
                                min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-primary mb-1"><i class="bi bi-wallet2 me-1"></i>Tipe
                                Pembayaran</label>
                            <select name="po[{{ $sup->id }}][payment_status]" class="form-select form-select-sm"
                                required>
                                <option value="Hutang" selected>Hutang (Tempo)</option>
                                <option value="Lunas">Lunas (Transfer)</option>
                                <option value="Beli">Beli (Cash Langsung)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-primary mb-1"><i
                                    class="bi bi-chat-text me-1"></i>Catatan (Opsional)</label>
                            <input type="text" name="po[{{ $sup->id }}][notes]" class="form-control form-control-sm"
                                placeholder="Contoh: Mohon dipacking kayu...">
                        </div>
                    </div>

                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center"><i class="bi bi-check2-square"></i></th>
                                <th width="35%">SKU & Daftar Material</th>
                                <th width="20%">Kebutuhan (Qty)</th>
                                <th width="20%">Harga Beli (Rp)</th>
                                <th width="20%">Subtotal Estimasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group['items'] as $item)
                                @php $mat = $item['material']; @endphp
                                <tr>
                                    <td class="text-center align-middle">
                                        <input class="form-check-input po-checkbox" type="checkbox"
                                            name="po[{{ $sup->id }}][items][{{ $mat->id }}][selected]"
                                            value="1" checked>
                                    </td>
                                    <td class="align-middle fw-bold">{{ $mat->sku }} - {{ $mat->name }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" class="form-control qty-input"
                                                name="po[{{ $sup->id }}][items][{{ $mat->id }}][qty]"
                                                min="0.01" value="{{ $item['qty_needed'] }}"
                                                data-original-qty="{{ $item['qty_needed'] }}"
                                                data-mat-name="{{ $mat->name }}" required>
                                            <span class="input-group-text">{{ $mat->unit->symbol ?? '' }}</span>
                                        </div>
                                        <small class="qty-warning mt-1 d-block" style="display: none;"></small>
                                    </td>
                                    <td>
                                        <input type="number" step="any"
                                            class="form-control form-control-sm price-input" min="0"
                                            name="po[{{ $sup->id }}][items][{{ $mat->id }}][price]"
                                            value="{{ $mat->purchase_price }}" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm subtotal-display bg-white"
                                            readonly>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end text-primary">TOTAL PO INI:</th>
                                <th>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">Rp</span>
                                        <input type="text"
                                            class="form-control form-control-sm po-total-display fw-bold text-primary bg-white"
                                            readonly>
                                    </div>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endforeach

        {{-- 2. ITEM TANPA SUPPLIER DEFAULT --}}
        @if (count($unassigned) > 0)
            <div class="card shadow-sm border-danger mb-4 unassigned-card">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i> Material Tanpa Supplier Default</h5>
                </div>
                <div class="card-body p-0">
                    <div class="alert alert-warning m-3">
                        Material di bawah ini belum dikaitkan dengan Supplier mana pun di Master Data. Silakan pilih manual,
                        atau biarkan kosong jika tidak ingin dipesan.
                    </div>
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="30%">SKU & Material</th>
                                <th width="25%">Pilih Supplier Tujuan</th>
                                <th width="20%">Qty</th>
                                <th width="25%">Harga Beli (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($unassigned as $item)
                                @php $mat = $item['material']; @endphp
                                <tr>
                                    <td class="align-middle fw-bold text-danger">{{ $mat->sku }} - {{ $mat->name }}
                                    </td>
                                    <td>
                                        <select class="form-select form-select-sm supplier-select"
                                            name="unassigned[{{ $mat->id }}][supplier_id]">
                                            <option value="">-- Abaikan (Tidak di-PO) --</option>
                                            @foreach ($allSuppliers as $asup)
                                                <option value="{{ $asup->id }}">{{ $asup->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01"
                                                class="form-control qty-input unassigned-qty" min="0.01"
                                                name="unassigned[{{ $mat->id }}][qty]"
                                                value="{{ $item['qty_needed'] }}"
                                                data-original-qty="{{ $item['qty_needed'] }}"
                                                data-mat-name="{{ $mat->name }}">
                                            <span class="input-group-text">{{ $mat->unit->symbol ?? '' }}</span>
                                        </div>
                                        <small class="qty-warning mt-1 d-block" style="display: none;"></small>
                                    </td>
                                    <td>
                                        <input type="number" step="any"
                                            class="form-control form-control-sm price-input unassigned-price"
                                            name="unassigned[{{ $mat->id }}][price]"
                                            value="{{ $mat->purchase_price }}">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- GRAND TOTAL AREA --}}
        <div class="card shadow border-success mb-4 mt-5">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold">GRAND TOTAL ESTIMASI</h4>
                    <small class="text-muted">Total biaya yang akan dikeluarkan untuk semua PO di atas.</small>
                </div>
                <h2 class="mb-0 fw-bold text-success" id="grandTotalDisplay">Rp 0</h2>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-5">
            <a href="{{ route('po.index') }}" class="btn btn-secondary btn-lg me-3">Batal</a>
            <button type="submit" class="btn btn-success btn-lg shadow"><i class="bi bi-check-circle me-2"></i>
                Konfirmasi & Generate PO</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            function calculateAll() {
                let grandTotal = 0;

                $('.po-card').each(function() {
                    let poTotal = 0;

                    $(this).find('tbody tr').each(function() {
                        let row = $(this);
                        let isChecked = row.find('.po-checkbox').is(':checked');

                        let qtyInput = row.find('.qty-input');
                        let qty = parseFloat(qtyInput.val()) || 0;
                        let originalQty = parseFloat(qtyInput.data('original-qty')) || 0;
                        let matName = qtyInput.data('mat-name');
                        let price = parseFloat(row.find('.price-input').val()) || 0;

                        let warningEl = row.find('.qty-warning');

                        if (isChecked) {
                            let subtotal = qty * price;
                            poTotal += subtotal;
                            row.find('.subtotal-display').val(subtotal.toLocaleString('id-ID'));

                            if (qty < originalQty) {
                                let diff = originalQty - qty;
                                warningEl.html(`⚠️ ${matName} akan kurang <b>-${diff}</b>`)
                                    .removeClass('text-success').addClass('text-danger').show();
                            } else if (qty > originalQty) {
                                let diff = qty - originalQty;
                                warningEl.html(`ℹ️ ${matName} akan berlebih <b>+${diff}</b>`)
                                    .removeClass('text-danger').addClass('text-success').show();
                            } else {
                                warningEl.hide();
                            }
                        } else {
                            row.find('.subtotal-display').val('0');
                            warningEl.hide();
                        }
                    });

                    $(this).find('.po-total-display').val(poTotal.toLocaleString('id-ID'));
                    grandTotal += poTotal;
                });

                $('.unassigned-card tbody tr').each(function() {
                    let row = $(this);
                    let supplierId = row.find('.supplier-select').val();

                    let qtyInput = row.find('.unassigned-qty');
                    let qty = parseFloat(qtyInput.val()) || 0;
                    let originalQty = parseFloat(qtyInput.data('original-qty')) || 0;
                    let matName = qtyInput.data('mat-name');
                    let price = parseFloat(row.find('.unassigned-price').val()) || 0;

                    let warningEl = row.find('.qty-warning');

                    if (supplierId) {
                        let subtotal = qty * price;
                        grandTotal += subtotal;

                        if (qty < originalQty) {
                            let diff = originalQty - qty;
                            warningEl.html(`⚠️ ${matName} akan kurang <b>-${diff}</b>`)
                                .removeClass('text-success').addClass('text-danger').show();
                        } else if (qty > originalQty) {
                            let diff = qty - originalQty;
                            warningEl.html(`ℹ️ ${matName} akan berlebih <b>+${diff}</b>`)
                                .removeClass('text-danger').addClass('text-success').show();
                        } else {
                            warningEl.hide();
                        }
                    } else {
                        warningEl.hide();
                    }
                });

                $('#grandTotalDisplay').text('Rp ' + grandTotal.toLocaleString('id-ID'));
            }

            calculateAll();
            $(document).on('input', '.qty-input, .price-input', calculateAll);
            $(document).on('change', '.po-checkbox, .supplier-select', calculateAll);
        });
    </script>
@endpush
