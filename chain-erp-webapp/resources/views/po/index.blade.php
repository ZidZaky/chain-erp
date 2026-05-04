@extends('layouts.app')
@section('title', 'Daftar Purchase Order')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Purchase Order (PO) Material</h3>
        <a href="{{ route('po.create') }}" class="btn btn-primary">+ Buat Draft PO Baru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show fw-bold" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show fw-bold" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ACTION BAR (Sembunyi secara default, Muncul jika ada checkbox yang dicentang) -->
    <div id="bulkActions" class="card shadow-sm border-primary mb-3" style="display: none; background-color: #e8f4fd;">
        <div class="card-body py-2 d-flex justify-content-between align-items-center">
            <span class="fw-bold text-primary"><span id="selectedCount">0</span> PO Terpilih</span>
            <div>
                <!-- Form Batalkan PO Massal -->
                <form action="{{ route('po.bulk_cancel') }}" method="POST" class="d-inline" id="formBulkCancel">
                    @csrf
                    <div id="hiddenCancelIds"></div>
                    <button type="button" class="btn btn-sm btn-danger me-2" id="btnBulkCancel">
                        <i class="bi bi-x-circle"></i> Batalkan PO Terpilih
                    </button>
                </form>

                <!-- Tombol Buka Modal Surat Jalan Massal -->
                <button type="button" class="btn btn-sm btn-success shadow" id="btnBulkSJ" data-bs-toggle="modal"
                    data-bs-target="#modalBulkSJ">
                    <i class="bi bi-truck"></i> Buat Surat Jalan Massal
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="poTable" class="table table-hover w-100 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">
                            <input type="checkbox" class="form-check-input" id="selectAll">
                        </th>
                        <th>Nomor PO</th>
                        <th>Tanggal Order</th>
                        <th>Supplier</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchaseOrders as $item)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input po-checkbox" value="{{ $item->id }}"
                                    data-status="{{ $item->status }}">
                            </td>
                            <td><span class="fw-bold">{{ $item->po_number }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d M Y') }}</td>
                            <td>{{ $item->supplier->name ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $badgeColor = 'secondary';
                                    if ($item->status == 'Submitted') {
                                        $badgeColor = 'warning text-dark';
                                    }
                                    if ($item->status == 'Approved') {
                                        $badgeColor = 'primary';
                                    }
                                    if ($item->status == 'Rejected' || $item->status == 'Dibatalkan') {
                                        $badgeColor = 'danger';
                                    }
                                    if ($item->status == 'Selesai') {
                                        $badgeColor = 'success';
                                    }
                                    if ($item->status == 'On Delivery') {
                                        $badgeColor = 'info text-dark';
                                    }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">{{ $item->status }}</span>
                            </td>
                            <td>
                                <a href="{{ route('po.show', $item->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL PEMBUATAN SURAT JALAN KILAT -->
    <div class="modal fade" id="modalBulkSJ" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('surat_jalan.store') }}" method="POST" class="modal-content border-0 shadow-lg">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-truck me-2"></i> Pengiriman Kilat (Manifest)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-success small mb-4">
                        Anda akan memberangkatkan <strong id="sjPoCount">0</strong> Purchase Order sekaligus. Silakan
                        lengkapi data armada di bawah ini:
                    </div>

                    <!-- Tempat menampung ID PO yang dipilih via JavaScript -->
                    <div id="hiddenSjIds"></div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Kirim</label>
                        <input type="date" name="delivery_date" class="form-control" value="{{ date('Y-m-d') }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Supir</label>
                        <input type="text" name="driver_name" class="form-control" placeholder="Masukkan nama supir..."
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                        <input type="text" name="license_plate" class="form-control" placeholder="Contoh: B 1234 CD"
                            required>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Simpan & Berangkatkan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#poTable').DataTable({
                "order": [
                    [1, "desc"]
                ], // Urutkan berdasarkan kolom nomor PO
                "columnDefs": [{
                        "orderable": false,
                        "targets": 0
                    } // Matikan sorting untuk kolom checkbox
                ]
            });

            // 1. Logika Checkbox Select All
            $('#selectAll').on('click', function() {
                // Hanya pilih checkbox yang sedang tampil di halaman (terfilter oleh pencarian DataTable)
                let rows = table.rows({
                    'search': 'applied'
                }).nodes();
                $('input[type="checkbox"].po-checkbox', rows).prop('checked', this.checked);
                validateBulkActions();
            });

            // 2. Logika ketika checkbox individual diklik
            $('#poTable tbody').on('change', 'input[type="checkbox"].po-checkbox', function() {
                // Ubah state selectAll jika tidak semua tercentang
                if (!this.checked) {
                    $('#selectAll').prop('checked', false);
                }
                validateBulkActions();
            });

            // 3. FUNGSI VALIDASI BISNIS LOGIC
            function validateBulkActions() {
                // Ambil semua checkbox yang tercentang di seluruh halaman DataTable
                let checkedBoxes = table.$('.po-checkbox:checked');
                let count = checkedBoxes.length;

                $('#selectedCount').text(count);

                if (count > 0) {
                    $('#bulkActions').slideDown(200);

                    let canMakeSJ = true;
                    let canCancel = true;

                    // Periksa status masing-masing PO yang dipilih
                    checkedBoxes.each(function() {
                        let status = $(this).data('status');

                        // Syarat SJ: SEMUA harus Approved
                        if (status !== 'Approved') canMakeSJ = false;

                        // Syarat Batal: SEMUA TIDAK BOLEH berstatus Selesai
                        if (status === 'Selesai') canCancel = false;
                    });

                    // Disable/Enable tombol berdasarkan aturan di atas
                    $('#btnBulkSJ').prop('disabled', !canMakeSJ);
                    $('#btnBulkCancel').prop('disabled', !canCancel);

                    // Beri tooltip agar user paham kenapa tombolnya mati
                    if (!canMakeSJ) {
                        $('#btnBulkSJ').attr('title',
                            'Fitur ini hanya aktif jika SEMUA PO yang dipilih berstatus Approved.');
                    } else {
                        $('#btnBulkSJ').removeAttr('title');
                    }

                } else {
                    $('#bulkActions').slideUp(200);
                    $('#selectAll').prop('checked', false);
                }
            }

            // 4. Aksi Tombol Batalkan Massal
            $('#btnBulkCancel').click(function() {
                let checkedBoxes = table.$('.po-checkbox:checked');
                if (confirm('Yakin ingin membatalkan ' + checkedBoxes.length + ' PO yang terpilih?')) {
                    $('#hiddenCancelIds').empty();

                    checkedBoxes.each(function() {
                        $('#hiddenCancelIds').append(
                            '<input type="hidden" name="po_ids[]" value="' + $(this).val() +
                            '">');
                    });

                    $('#formBulkCancel').submit();
                }
            });

            // 5. Aksi Buka Modal Surat Jalan
            $('#modalBulkSJ').on('show.bs.modal', function() {
                let checkedBoxes = table.$('.po-checkbox:checked');
                $('#sjPoCount').text(checkedBoxes.length);
                $('#hiddenSjIds').empty();

                checkedBoxes.each(function() {
                    $('#hiddenSjIds').append('<input type="hidden" name="po_ids[]" value="' + $(
                        this).val() + '">');
                });
            });
        });
    </script>
@endpush
