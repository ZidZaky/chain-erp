@extends('layouts.app')
@section('title', 'Input Hitung Fisik')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Input Hasil Hitung Fisik</h3>
            <p class="text-muted small">Nomor Dokumen: <span class="badge bg-dark">{{ $so->document_number }}</span></p>
        </div>
        <a href="{{ route('stock_opname.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>

    <form action="{{ route('stock_opname.storeCount', $so->id) }}" method="POST">
        @csrf
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="ps-3">No</th>
                                <th width="15%">Lokasi Rak</th>
                                <th width="40%">SKU & Nama Barang</th>
                                <th width="20%" class="text-center">Jumlah Fisik (Aktual)</th>
                                <th width="20%">Keterangan Kondisi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($so->details as $index => $item)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary">{{ $item->rak->nama_rak }}</span></td>
                                    <td>
                                        <strong>{{ $item->product->sku }}</strong><br>
                                        <small>{{ $item->product->name }}</small>
                                    </td>
                                    <td>
                                        <input type="number" name="physical_qty[{{ $item->id }}]"
                                            class="form-control text-center fw-bold border-primary" min="0" required
                                            placeholder="0">
                                    </td>
                                    <td class="pe-3">
                                        <input type="text" name="notes[{{ $item->id }}]" class="form-control form-control-sm"
                                            placeholder="Contoh: Barang berdebu">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light text-end py-3">
                <button type="submit" class="btn btn-success px-5 shadow"
                    onclick="return confirm('Pastikan semua angka sudah benar. Kirim hasil hitung ke Manager?')">
                    <i class="fas fa-paper-plane"></i> Kirim Hasil Hitung
                </button>
            </div>
        </div>
    </form>
@endsection
