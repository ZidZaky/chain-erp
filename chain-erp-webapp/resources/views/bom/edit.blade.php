@extends('layouts.app')
@section('title', 'Edit Resep')

@section('content')
    <div class="mb-4">
        <h3>Edit Bill of Materials: {{ $bom->bom_code }}</h3>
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

            <form action="{{ route('bom.update', $bom->id) }}" method="POST" id="bomForm">
                @csrf
                @method('PUT')

                <div class="row mb-4 bg-light p-3 rounded">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kode Resep</label>
                        <input type="text" name="bom_code" class="form-control"
                            value="{{ old('bom_code', $bom->bom_code) }}" required readonly>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Produk Jadi</label>
                        <input type="text" class="form-control"
                            value="{{ $bom->product->sku ?? '' }} - {{ $bom->product->name ?? '' }}" readonly>
                        <small class="text-danger">*Produk Jadi untuk resep ini tidak bisa diubah.</small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Catatan</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes', $bom->notes) }}">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label fw-bold">Status Resep</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $bom->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$bom->is_active ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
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
                        @foreach ($bom->bomDetails as $detail)
                            <tr>
                                <td>
                                    <select name="material_id[]" class="form-select select-material" required>
                                        <option value="">-- Pilih Material --</option>
                                        @foreach ($materials as $mat)
                                            <option value="{{ $mat->id }}" data-unit="{{ $mat->unit->symbol ?? '-' }}"
                                                {{ $detail->material_id == $mat->id ? 'selected' : '' }}>
                                                {{ $mat->sku }} - {{ $mat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="quantity[]" class="form-control"
                                            value="{{ $detail->quantity }}" required>
                                        <span
                                            class="input-group-text unit-label">{{ $detail->material->unit->symbol ?? 'UoM' }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger remove-row"
                                        {{ count($bom->bomDetails) == 1 ? 'disabled' : '' }}>Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="addRow">+ Tambah Material
                    Lain</button>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('bom.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Update Resep</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const materials = @json($materials);
            $('#addRow').click(function() {
                let options = '<option value="">-- Pilih Material --</option>';
                materials.forEach(function(mat) {
                    let unitSymbol = mat.unit ? mat.unit.symbol : '-';
                    options +=
                        `<option value="${mat.id}" data-unit="${unitSymbol}">${mat.sku} - ${mat.name}</option>`;
                });
                let newRow = `
                <tr>
                    <td><select name="material_id[]" class="form-select select-material" required>${options}</select></td>
                    <td><div class="input-group"><input type="number" step="0.01" name="quantity[]" class="form-control" placeholder="0" required><span class="input-group-text unit-label">UoM</span></div></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row">Hapus</button></td>
                </tr>
            `;
                $('#bomDetailsTable tbody').append(newRow);
                updateRemoveButtons();
            });
            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
                updateRemoveButtons();
            });
            $(document).on('change', '.select-material', function() {
                let unit = $(this).find(':selected').data('unit');
                $(this).closest('tr').find('.unit-label').text(unit || 'UoM');
            });

            function updateRemoveButtons() {
                let rowCount = $('#bomDetailsTable tbody tr').length;
                $('.remove-row').prop('disabled', rowCount === 1);
            }
        });
    </script>
@endpush
