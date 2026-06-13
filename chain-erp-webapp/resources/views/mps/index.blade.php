@extends('layouts.app')
@section('title', 'Master Production Schedule')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Rencana Produksi (MPS)</h3>
        <a href="{{ route('mps.create') }}" class="btn btn-primary">+ Tambah Rencana Produksi</a>
    </div>
    @include('components.auth-messages')

    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body">
            <form action="{{ route('mps.calculate') }}" method="GET" class="d-flex align-items-center">
                <label class="fw-bold me-3">Kalkulasi Kebutuhan Material (MRP) untuk Tanggal:</label>
                <input type="date" name="target_date" class="form-control w-25 me-3" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                <button type="submit" class="btn btn-success fw-bold">Jalankan MRP Engine 🚀</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <table id="mpsTable" class="table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Kode Rencana</th>
                        <th>Tanggal Produksi</th>
                        <th>Produk Jadi (FG)</th>
                        <th>Target Qty</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($schedules as $item)
                        <tr>
                            <td><span class="fw-bold">{{ $item->mps_code }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($item->target_date)->format('d M Y') }}</td>
                            <td>{{ $item->product->sku ?? '-' }} - {{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->qty_plan }} {{ $item->product->unit->symbol ?? '' }}</td>
                            <td>
                                @if ($item->status == 'Draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($item->status == 'Calculated')
                                    <span class="badge bg-info text-dark">Terkalkulasi</span>
                                @elseif($item->status == 'Canceled')
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @else
                                    <span class="badge bg-success">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    @if ($item->status == 'Draft')
                                        <a href="{{ route('mps.edit', $item->id) }}"
                                            class="btn btn-sm btn-warning me-2">Edit</a>
                                    @endif
                                    @if (!in_array($item->status, ['Scheduled', 'Completed', 'Canceled']))
                                        <form action="{{ route('mps.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan rencana ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#mpsTable').DataTable({
                "order": [
                    [1, "desc"]
                ] // Urutkan dari tanggal terbaru
            });
        });
    </script>
@endpush
