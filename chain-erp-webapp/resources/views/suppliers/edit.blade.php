@extends('layouts.app')
@section('title', 'Edit Supplier')

@section('content')
    <div class="mb-4">
        <h3>Edit Data Supplier: {{ $supplier->name }}</h3>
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

            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">Kode Supplier</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $supplier->code) }}"
                            required>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label fw-bold">Nama Supplier / Perusahaan</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}"
                            required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kota</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $supplier->city) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Material / Produk yang Disediakan (Opsional)</label>
                    <select name="product_ids[]" class="form-select" multiple style="height: 120px;">
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}"
                                {{ $supplier->products->contains($product->id) ? 'selected' : '' }}>
                                {{ $product->sku }} - {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac)
                        untuk memilih lebih dari satu.</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $supplier->address) }}</textarea>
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
                            @forelse($supplier->contacts as $index => $contact)
                                <tr>
                                    <td><input type="text" name="contacts[{{ $index }}][contact_person]"
                                            class="form-control" value="{{ $contact->contact_person }}" required></td>
                                    <td><input type="text" name="contacts[{{ $index }}][phone]"
                                            class="form-control" value="{{ $contact->phone }}" required></td>
                                    <td><input type="email" name="contacts[{{ $index }}][email]"
                                            class="form-control" value="{{ $contact->email }}"></td>
                                    <td class="text-center"><button type="button"
                                            class="btn btn-sm btn-danger remove-row"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            @empty
                                {{-- Fallback jika supplier lama belum punya data kontak --}}
                                <tr>
                                    <td><input type="text" name="contacts[0][contact_person]" class="form-control"
                                            required placeholder="Nama PIC"></td>
                                    <td><input type="text" name="contacts[0][phone]" class="form-control" required
                                            placeholder="0812..."></td>
                                    <td><input type="email" name="contacts[0][email]" class="form-control"
                                            placeholder="email@domain.com"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"
                                            disabled><i class="bi bi-trash"></i></button></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4"><i class="bi bi-pencil-square me-1"></i> Update
                        Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Mulai index dari jumlah kontak yang sudah ada (minimal 1 jika kosong)
            let contactIndex = {{ $supplier->contacts->count() > 0 ? $supplier->contacts->count() : 1 }};

            // Tambah Baris Baru
            $('#addContact').click(function() {
                let newRow = `
                <tr>
                    <td><input type="text" name="contacts[${contactIndex}][contact_person]" class="form-control" required placeholder="Nama PIC"></td>
                    <td><input type="text" name="contacts[${contactIndex}][phone]" class="form-control" required placeholder="0812..."></td>
                    <td><input type="email" name="contacts[${contactIndex}][email]" class="form-control" placeholder="email@domain.com"></td>
                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger remove-row"><i class="bi bi-trash"></i></button></td>
                </tr>
            `;
                $('#contactTable tbody').append(newRow);
                contactIndex++;
            });

            // Hapus Baris (Cegah hapus jika tinggal 1 baris)
            $(document).on('click', '.remove-row', function() {
                if ($('#contactTable tbody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    alert('Supplier minimal harus memiliki 1 kontak!');
                }
            });
        });
    </script>
@endpush
