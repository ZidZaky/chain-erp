@extends('layouts.app')
@section('title', 'Tambah Satuan')

@section('content')
    <div class="mb-4">
        <h3>Tambah Satuan (UoM) Baru</h3>
    </div>

    <div class="card shadow-sm border-0 col-md-6">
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

            <form action="{{ route('units.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Satuan</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Kilogram, Pieces, Liter"
                        value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Simbol Satuan</label>
                    <input type="text" name="symbol" class="form-control" placeholder="Contoh: Kg, Pcs, L"
                        value="{{ old('symbol') }}" required>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('units.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Satuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
