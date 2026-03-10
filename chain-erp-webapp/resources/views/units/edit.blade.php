@extends('layouts.app')
@section('title', 'Edit Satuan')

@section('content')
    <div class="mb-4">
        <h3>Edit Data Satuan: {{ $unit->name }}</h3>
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

            <form action="{{ route('units.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Satuan</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $unit->name) }}"
                        required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Simbol Satuan</label>
                    <input type="text" name="symbol" class="form-control" value="{{ old('symbol', $unit->symbol) }}"
                        required>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('units.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4">Update Satuan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
