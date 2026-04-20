@extends('layouts.app')
@section('title', 'Tambah Supplier')

@section('content')
    <div class="mb-4">
        <h3>Tambah Data Supplier Baru</h3>
    </div>

    <div class="card shadow-sm border-0 col-md-10">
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

            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kode Supplier</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code') }}"
                            placeholder="SUP-001" required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label fw-bold">Nama Supplier / Perusahaan</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                            placeholder="PT Makmur Jaya" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kota</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}"
                            placeholder="Contoh: Surabaya">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Material / Produk yang Disediakan (Opsional)</label>
                    <select name="product_ids[]" class="form-select" multiple style="height: 120px;">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->sku }} - {{ $product->name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac)
                        untuk memilih lebih dari satu produk.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Alamat detail perusahaan...">{{ old('address') }}</textarea>
                </div>

                <div class="mb-4 p-3 bg-light rounded border">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="form-label fw-bold text-primary mb-0"><i class="bi bi-people-fill me-2"></i>Daftar
                            Kontak Person</label>
                        <button type="button" class="btn btn-sm btn-success" id="addContact"><i class="bi bi-plus"></i>
                            Tambah Kontak</button>
                    </div>

                    <table class="table table-bordered bg-white" id="contactTable">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Kontak <span class="text-danger">*</span></th>
                                <th>No. Telepon/WA <span class="text-danger">*</span></th>
                                <th>Email</th>
                                <th width="5%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="contacts[0][contact_person]" class="form-control" required
                                        placeholder="Nama PIC"></td>
                                <td><input type="text" name="contacts[0][phone]" class="form-control" required
                                        placeholder="0812..."></td>
                                <td><input type="email" name="contacts[0][email]" class="form-control"
                                        placeholder="email@domain.com"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"
                                        disabled><i class="bi bi-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let contactIndex = 0;

            // Tambah Baris Baru
            $('#addContact').click(function() {
                contactIndex++;
                let newRow = `
                <tr>
                    <td><input type="text" name="contacts[${contactIndex}][contact_person]" class="form-control" required placeholder="Nama PIC"></td>
                    <td><input type="text" name="contacts[${contactIndex}][phone]" class="form-control" required placeholder="0812..."></td>
                    <td><input type="email" name="contacts[${contactIndex}][email]" class="form-control" placeholder="email@domain.com"></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"><i class="bi bi-trash"></i></button></td>
                </tr>
            `;
                $('#contactTable tbody').append(newRow);
            });

            // Hapus Baris
            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
            });
        });
    </script>
@endpush
