@extends('layouts.app')
@section('title', 'Buat Work Order')

@section('content')
    <div class="mb-4">
        <h3>Jadwalkan Surat Perintah Kerja (SPK)</h3>
        <p class="text-muted">Pembuatan SPK wajib mengacu pada Master Production Schedule (MPS) yang telah dikalkulasi.</p>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-danger">
            <h6 class="fw-bold mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan pada input:</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0 col-lg-8">
        <div class="card-body p-4">
            <form action="{{ route('work-orders.store') }}" method="POST">
                @csrf

                <div class="mb-4 p-3 bg-light border border-primary border-opacity-25 rounded">
                    <label class="form-label fw-bold text-primary"><i class="bi bi-file-earmark-check me-2"></i>Pilih
                        Dokumen
                        MPS</label>
                    <select name="mps_id" id="mpsSelect" class="form-select border-primary" required>
                        <option value="">-- Pilih Rencana Produksi (MPS) --</option>
                        @foreach ($mpsList as $mps)
                            <option value="{{ $mps->id }}"
                                data-productname="{{ $mps->product->sku }} - {{ $mps->product->name }}"
                                data-qty="{{ $mps->qty_plan }}" data-targetdate="{{ $mps->target_date }}"
                                {{ $selectedMps && $selectedMps->id == $mps->id ? 'selected' : '' }}>
                                {{ $mps->mps_code }} | {{ $mps->product->name }} ({{ $mps->qty_plan }} unit)
                            </option>
                        @endforeach
                    </select>
                    @if ($mpsList->isEmpty())
                        <small class="text-danger mt-1 d-block"><i class="bi bi-exclamation-triangle"></i> Tidak ada dokumen
                            MPS yang berstatus "Calculated". Silakan kalkulasi MRP terlebih dahulu di menu Jadwal
                            Produksi.</small>
                    @endif
                </div>

                <div class="row mb-4">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold text-muted">Barang Jadi yang Diproduksi</label>
                        <input type="text" id="productDisplay" class="form-control bg-secondary bg-opacity-10 text-muted"
                            readonly placeholder="Akan terisi otomatis setelah memilih MPS..."
                            value="{{ $selectedMps ? $selectedMps->product->sku . ' - ' . $selectedMps->product->name : '' }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold text-muted">Target Qty</label>
                        <input type="text" id="qtyDisplay"
                            class="form-control bg-secondary bg-opacity-10 text-muted fw-bold" readonly placeholder="0"
                            value="{{ $selectedMps->qty_plan ?? '' }}">
                    </div>
                </div>

                <hr class="mb-4">

                <h6 class="fw-bold mb-3">Penjadwalan SPK</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tanggal Mulai (Start Date)</label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" readonly
                            required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Target Selesai (End Date)</label>
                        <input type="date" name="end_date" id="endDateInput" class="form-control"
                            value="{{ $selectedMps->target_date ?? date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Instruksi / Catatan SPK</label>
                    <textarea name="notes" class="form-control" rows="2"
                        placeholder="Tuliskan instruksi khusus untuk operator mesin / tim produksi jika ada..."></textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('work-orders.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" id="submitBtn"
                        {{ $mpsList->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-gear-fill me-1"></i> Generate SPK
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Ketika Dropdown MPS dipilih, otomatis isi kolom read-only
            $('#mpsSelect').change(function() {
                let selectedOption = $(this).find(':selected');

                // Ambil data dari atribut HTML option
                let productName = selectedOption.data('productname');
                let qtyPlan = selectedOption.data('qty');
                let targetDate = selectedOption.data('targetdate');

                if ($(this).val() !== "") {
                    $('#productDisplay').val(productName);
                    $('#qtyDisplay').val(qtyPlan);
                    $('#endDateInput').val(targetDate); // Set target selesai sesuai MPS
                } else {
                    $('#productDisplay').val('');
                    $('#qtyDisplay').val('');
                }
            });
        });
    </script>
@endpush
