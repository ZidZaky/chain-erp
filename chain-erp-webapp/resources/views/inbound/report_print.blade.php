<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan QC - {{ $inbound->reference_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
        }

        .container {
            width: 90%;
            margin: auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border: none;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            vertical-align: top;
        }

        .main-table th {
            background-color: #f2f2f2;
        }

        .tally-list {
            margin: 0;
            padding-left: 15px;
            color: #d32f2f;
            margin-bottom: 8px;
        }

        .footer {
            margin-top: 50px;
        }

        .signature-box {
            float: right;
            width: 250px;
            text-align: center;
        }

        .no-print-btn {
            background: #555;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            .no-print-btn {
                display: none;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .container {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <button class="no-print-btn" onclick="window.print()">🖨️ Cetak Laporan / Simpan PDF</button>

        <div class="header">
            <h1 style="margin:0;">LAPORAN QUALITY CONTROL (QC)</h1>
            <p style="margin:5px;">PT FUBORU INDONESIA - SISTEM MANAJEMEN GUDANG</p>
        </div>

        <table class="info-table">
            <tr>
                <td width="20%"><strong>No. Referensi</strong></td>
                <td width="30%">: {{ $inbound->reference_number }}</td>
                <td width="20%"><strong>Tanggal Masuk</strong></td>
                <td width="30%">: {{ \Carbon\Carbon::parse($inbound->received_date)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td><strong>Tipe Inbound</strong></td>
                <td>: {{ $inbound->reference_type }}</td>
                <td><strong>Supplier/Origin</strong></td>
                <td>:
                    <!-- PERBAIKAN: Menarik nama supplier dari relasi yang baru -->
                    @if ($inbound->reference_type === 'Surat Jalan')
                        @php
                            $suppliers = $inbound->surat_jalan->details
                                ->pluck('purchaseOrder.supplier.name')
                                ->filter()
                                ->unique()
                                ->implode(', ');
                        @endphp
                        {{ $suppliers ?: 'Beragam Supplier' }}
                    @else
                        Produksi Internal (Pabrik)
                    @endif
                </td>
            </tr>
        </table>

        <table class="main-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Barang / SKU</th>
                    <th width="10%">Waktu QC</th>
                    <th width="10%">Qty Lolos</th>
                    <th width="10%">Qty Cacat</th>
                    <th width="30%">Rincian Cacat & Catatan Tambahan</th>
                    <th width="15%">Pemeriksa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inbound->qc_inspections as $index => $qc)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $qc->product->sku }}</strong><br>{{ $qc->product->name }}</td>
                        <td>{{ $qc->created_at->format('H:i') }} WIB</td>
                        <td style="color: green; font-weight: bold; text-align: center;">
                            {{ number_format($qc->qty_pass, 0) }}</td>
                        <td style="color: red; font-weight: bold; text-align: center;">
                            {{ number_format($qc->qty_reject, 0) }}</td>
                        <td>
                            @php
                                $tallies = json_decode($qc->defect_tallies, true) ?? [];
                            @endphp

                            @if (count($tallies) > 0)
                                <div><strong>Rincian Kegagalan Standar:</strong></div>
                                <ul class="tally-list">
                                    @foreach ($tallies as $kriteria => $jumlah)
                                        <li>{{ $kriteria }} (<strong>{{ $jumlah }} unit</strong>)</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($qc->notes)
                                <div>
                                    <strong>Catatan Staf:</strong><br>
                                    <span style="font-style: italic;">"{{ $qc->notes }}"</span>
                                </div>
                            @elseif(count($tallies) == 0)
                                -
                            @endif
                        </td>
                        <td>{{ $qc->user->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <div style="float: left; font-size: 11px;">
                Dicetak otomatis oleh sistem pada: {{ now()->format('d/m/Y H:i:s') }}
            </div>
            <div class="signature-box">
                <p>Sidoarjo, {{ now()->format('d F Y') }}</p>
                <p style="margin-bottom: 60px;">Supervisor Gudang,</p>
                <p><strong>( ________________________ )</strong></p>
            </div>
        </div>
    </div>
</body>

</html>
