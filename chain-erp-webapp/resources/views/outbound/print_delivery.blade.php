<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan - {{ $outbound->outbound_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            color: #333;
            line-height: 1.5;
            font-size: 13px;
        }

        .container {
            width: 95%;
            margin: auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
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
        }

        .main-table th {
            background-color: #f2f2f2;
        }

        .signature-box {
            width: 100%;
            margin-top: 50px;
            display: table;
        }

        .signature-col {
            display: table-cell;
            text-align: center;
            width: 33%;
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
        <button class="no-print-btn" onclick="window.print()">🖨️ Cetak Surat Jalan</button>

        <div class="header">
            <div>
                <h2>SURAT JALAN (DELIVERY NOTE)</h2>
                <strong>PT FUBORU INDONESIA</strong><br>
                <small>Sistem Manajemen Gudang</small>
            </div>
            <div style="text-align: right;">
                <h3 style="margin:0; color:#444;">{{ $outbound->outbound_number }}</h3>
                <small>Tanggal: {{ \Carbon\Carbon::parse($outbound->shipping_date)->format('d F Y') }}</small>
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td width="15%"><strong>Kepada Yth.</strong></td>
                <td width="35%">: {{ $outbound->recipient_name }}</td>
                <td width="15%"><strong>Armada/Driver</strong></td>
                <td width="35%">: {{ $outbound->driver_name ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td colspan="3">: {{ $outbound->shipping_address }}</td>
            </tr>
            <tr>
                <td><strong>Catatan</strong></td>
                <td colspan="3">: {{ $outbound->notes ?? '-' }}</td>
            </tr>
        </table>

        <table class="main-table">
            <thead>
                <tr>
                    <th width="5%" style="text-align: center;">No</th>
                    <th width="20%">SKU</th>
                    <th width="45%">Nama Barang</th>
                    <th width="15%" style="text-align: center;">Qty Dikirim</th>
                    <th width="15%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($outbound->details as $index => $item)
                    @if($item->qty_picked > 0)
                        <tr>
                            <td style="text-align: center;">{{ $index + 1 }}</td>
                            <td><strong>{{ $item->product->sku }}</strong></td>
                            <td>{{ $item->product->name }}</td>
                            <td style="text-align: center; font-weight: bold;">{{ $item->qty_picked }}</td>
                            <td></td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <div class="signature-box">
            <div class="signature-col">
                <p>Penerima,</p>
                <br><br><br>
                <p><strong>( ________________________ )</strong></p>
            </div>
            <div class="signature-col">
                <p>Driver / Ekspedisi,</p>
                <br><br><br>
                <p><strong>( ________________________ )</strong></p>
            </div>
            <div class="signature-col">
                <p>Hormat Kami (Gudang),</p>
                <br><br><br>
                <p><strong>( {{ $outbound->user->name ?? 'Admin Gudang' }} )</strong></p>
            </div>
        </div>
    </div>
</body>

</html>
