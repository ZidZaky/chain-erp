@extends('layouts.app')
@section('title', 'Daftar Penerimaan Barang (Inbound)')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Daftar Penerimaan Barang (Inbound)</h3>
        <a href="{{ route('inbound.create') }}" class="btn btn-primary">
            + Tambah Inbound Baru
        </a>
    </div>

    <div class="card shadow-sm border-0 w-100">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Referensi</th>
                            <th>Tipe Referensi</th>
                            <th>Produk</th>
                            <th>Jml Diharapkan</th>
                            <th>Tgl Terima</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inbounds as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $item->reference_number }}</strong></td>
                                <td>{{ $item->reference_type }}</td>
                                {{-- Mengambil nama produk dari tabel produk zidann, pake '??' jaga-jaga kalau datanya kosong
                                --}}
                                <td>{{ $item->product->name ?? 'Produk Tidak Ditemukan' }}</td>
                                <td>{{ $item->expected_qty }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->received_date)->format('d M Y') }}</td>
                                <td>
                                    @if($item->status == 'Pending QC')
                                        <span class="badge bg-warning text-dark">Pending QC</span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        {{-- Tombol Detail/QC --}}
                                        <a href="{{ route('inbound.show', $item->id) }}"
                                            class="btn btn-sm btn-outline-info">Detail / QC</a>

                                        {{-- cetak qr --}}
                                        @if($item->status == 'Completed' && $item->product->qr_token)
                                            <a href="{{ route('product.print-qr', $item->product->id) }}" target="_blank"
                                                class="btn btn-sm btn-dark"> <i class="fas fa-qrcode"></i> QR </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data penerimaan barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
