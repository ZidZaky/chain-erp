@extends('layouts.app')
@section('title', 'Buat Resep Baru')

@section('content')
    <div class="mb-4">
        <h3>Buat Bill of Materials (Resep) Baru</h3>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('bom.store') }}" method="POST" id="bomForm">
                @csrf
                <div class="row mb-4 bg-light p-3 rounded">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Resep</label>
                        <input type="text" name="bom_code" class="form-control" value="{{ old('bom_code') }}"
                            placeholder="BOM-001" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Pilih Produk Jadi</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Pilih Produk (Finished Good) --</option>
                            @foreach ($finishedGoods as $fg)
                                <option value="{{ $fg->id }}">{{ $fg->sku }} - {{ $fg->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">*Hanya menampilkan FG yang belum punya resep.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}"
                            placeholder="Contoh: Resep standar V1">
                    </div>
                </div>

                <h5 class="mb-3">Komposisi Bahan Baku (Material)</h5>
                <table class="table table-bordered" id="bomDetailsTable">
                    <thead class="table-secondary">
                        <tr>
                            <th width="50%">Material / Bahan Baku</th>
                            <th width="30%">Kebutuhan (Qty) untuk 1 Produk Jadi</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="material_id[]" class="form-select select-material" required>
                                    <option value="">-- Pilih Material --</option>
                                    @foreach ($materials as $mat)
                                        <option value="{{ $mat->id }}" data-unit="{{ $mat->unit->symbol ?? '-' }}">
                                            {{ $mat->sku }} - {{ $mat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="quantity[]" class="form-control"
                                        placeholder="0" required>
                                    <span class="input-group-text unit-label">UoM</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger remove-row" disabled>Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="addRow">+ Tambah Material
                    Lain</button>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('bom.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Resep</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            // Data materials dilempar dari backend ke JS untuk dipakai saat nambah row
            const materials = @json($materials);

            // Fungsi Tambah Baris
            $('#addRow').click(function() {
                let options = '<option value="">-- Pilih Material --</option>';
                materials.forEach(function(mat) {
                    let unitSymbol = mat.unit ? mat.unit.symbol : '-';
                    options +=
                        `<option value="${mat.id}" data-unit="${unitSymbol}">${mat.sku} - ${mat.name}</option>`;
                });

                let newRow = `
                <tr>
                    <td>
                        <select name="material_id[]" class="form-select select-material" required>
                            ${options}
                        </select>
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="number" step="0.01" name="quantity[]" class="form-control" placeholder="0" required>
                            <span class="input-group-text unit-label">UoM</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button>
                    </td>
                </tr>
            `;
                $('#bomDetailsTable tbody').append(newRow);
                updateRemoveButtons();
            });

            // Fungsi Hapus Baris
            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
                updateRemoveButtons();
            });

            // [MODIFIKASI] Update UoM & Cek Duplikasi saat material dipilih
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
                    return; // Hentikan fungsi di sini
                }

                // 3. Jika Tidak Duplikat, isi UoM
                let unit = currentSelect.find(':selected').data('unit');
                currentSelect.closest('tr').find('.unit-label').text(unit || 'UoM');
            });


            // Cek agar baris terakhir gak bisa dihapus
            function updateRemoveButtons() {
                let rowCount = $('#bomDetailsTable tbody tr').length;
                $('.remove-row').prop('disabled', rowCount === 1);
            }

            // Panggil sekali di awal untuk set state tombol hapus
            updateRemoveButtons();
        });
    </script>
@endpush
