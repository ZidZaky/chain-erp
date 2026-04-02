@extends('layouts.app')
@section('title', 'Edit Supplier')

@section('content')
    <div class="mb-4">
        <h3>Edit Data Supplier: {{ $supplier->name }}</h3>
    </div>

    <div class="card shadow-sm border-0 col-md-8">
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
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Supplier</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $supplier->code) }}"
                            required>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Nama Supplier / Perusahaan</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $supplier->name) }}"
                            required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Contact Person</label>
                        <input type="text" name="contact_person" class="form-control"
                            value="{{ old('contact_person', $supplier->contact_person) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $supplier->phone) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $supplier->email) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Kota</label>
                        <input type="text" name="city" class="form-control"
                            value="{{ old('city', $supplier->city) }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $supplier->address) }}</textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
