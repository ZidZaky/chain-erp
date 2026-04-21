<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print PO - {{ $po->po_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Pengaturan Kertas A4 */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            background-color: #fff;
        }

        .paper {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0 auto;
            background: white;
        }

        /* Styling Kop Surat */
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            max-width: 150px;
        }

        .ttd-box {
            margin-top: 50px;
            width: 200px;
            float: right;
            text-align: center;
        }

        .ttd-image {
            max-width: 200px;
            margin: 0px 0;
        }

        /* Hilangkan tombol Cetak/Kembali saat di-print (CTRL+P) */
        @media print {
            body {
                background: none;
            }

            .paper {
                margin: 0;
                padding: 0;
                box-shadow: none;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="text-center my-3 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Cetak Dokumen / Simpan PDF
        </button>
    </div>

    <div class="paper shadow-sm">

        <div class="row kop-surat align-items-center">
            <div class="col-3 text-center">
                <h1 class="fw-bold">FUBORU</h1>
            </div>
            <div class="col-9 text-center">
                <h4 class="fw-bold mb-1">{{ $template->company_name }}</h4>
                <p class="mb-0">{{ $template->company_address }}</p>
                <p class="mb-0">{{ $template->company_contact }}</p>
            </div>
        </div>

        <h4 class="text-center fw-bold text-decoration-underline mb-4">PURCHASE ORDER</h4>

        <div class="row mb-4">
            <div class="col-6">
                <p class="mb-1"><strong>Kepada Yth.</strong></p>
                <p class="mb-0 fw-bold">{{ $po->supplier->name ?? '-' }}</p>
                <p class="mb-0">{{ $po->supplier->address ?? '-' }}</p>
                <p class="mb-0">{{ $po->supplier->city ?? '-' }}</p>
                <p class="mb-0">Up: {{ $po->supplier->contact_person ?? '-' }} ({{ $po->supplier->phone ?? '-' }})</p>
            </div>
            <div class="col-6 text-end">
                <p class="mb-1"><strong>Nomor PO :</strong> {{ $po->po_number }}</p>
                <p class="mb-1"><strong>Tanggal :</strong>
                    {{ \Carbon\Carbon::parse($po->order_date)->format('d F Y') }}</p>
                <p class="mb-1"><strong>Estimasi Kirim:</strong>
                    {{ $po->expected_delivery_date ? \Carbon\Carbon::parse($po->expected_delivery_date)->format('d F Y') : '-' }}
                </p>
            </div>
        </div>

        <p>{{ $template->opening_text }}</p>

        <table class="table table-bordered border-dark">
            <thead>
                <tr class="text-center">
                    <th>No.</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang / Deskripsi</th>
                    <th>Qty</th>
                    <th>Satuan</th>
                    <th>Harga Satuan (Rp)</th>
                    <th>Subtotal (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach ($po->details as $detail)
                    @php
                        // Cek apakah barang ini disetujui (qty_approved > 0)
                        $finalQty = $detail->qty_approved !== null ? $detail->qty_approved : $detail->qty_ordered;
                        if ($po->status != 'Submitted' && $finalQty == 0) {
                            continue;
                        } // Skip (Sembunyikan) jika di-ACC 0
                    @endphp
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{ $detail->material->sku ?? '-' }}</td>
                        <td>{{ $detail->material->name ?? '-' }}</td>
                        <td class="text-center">{{ $finalQty }}</td>
                        <td class="text-center">{{ $detail->material->unit->symbol ?? '' }}</td>
                        <td class="text-end">{{ number_format($detail->price_per_unit, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold">{{ number_format($detail->total_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end">GRAND TOTAL :</th>
                    <th class="text-end fw-bold fs-5">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <p><strong>Catatan Tambahan:</strong><br>
            {{ $po->notes ?? $template->closing_text }}
        </p>

        <div class="ttd-box">
            <p class="mb-1">Hormat Kami,</p>
            <p class="mb-0 fw-bold">{{ $template->company_name }}</p>

            @if ($template->ttd_image)
                <img src="{{ asset('storage/' . $template->ttd_image) }}" class="ttd-image" alt="TTD">
            @else
                <br><br><br>
            @endif

            <p class="text-decoration-underline fw-bold mb-0">
                {{ $po->userApproved->name ?? $template->signatory_name }}
            </p>
            <p class="mb-0">
                {{ $po->userApproved ? 'Manager Pembelian' : $template->signatory_role }}
            </p>
        </div>

    </div>
</body>

</html>
