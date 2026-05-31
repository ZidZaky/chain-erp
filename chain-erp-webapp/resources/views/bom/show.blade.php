@extends('layouts.app')
@section('title', 'Detail Bill Of Material (Resep)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Detail Bill of Materials</h3>
        <a href="{{ route('bom.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    @include('components.auth-messages')

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title border-bottom border-light pb-2">Produk Jadi</h5>
                    <p class="mb-1"><strong>Kode Resep:</strong> {{ $bom->bom_code }}</p>
                    <p class="mb-1"><strong>Status:</strong> {{ $bom->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>
                    <hr class="border-light">
                    <h4>{{ $bom->product->name ?? '-' }}</h4>
                    <p class="mb-0">SKU: {{ $bom->product->sku ?? '-' }}</p>
                    <p class="mb-0">Satuan FG: 1 {{ $bom->product->unit->symbol ?? 'Unit' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">Daftar Bahan Baku / Komponen Yang Dibutuhkan</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>SKU Material</th>
                                <th>Nama Material</th>
                                <th class="text-end">Kebutuhan (Qty)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bom->bomDetails as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary">{{ $detail->material->sku ?? '-' }}</span></td>
                                    <td>{{ $detail->material->name ?? 'Material Dihapus' }}</td>
                                    <td class="text-end fw-bold text-danger">
                                        {{ number_format($detail->quantity, 2) }}
                                        {{ $detail->material->unit->symbol ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
