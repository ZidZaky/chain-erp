<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stock Opname - {{ $so->document_number }}</title>
    <style>
        /* CSS khusus untuk Print/PDF */
        @media print {
            @page { margin: 1cm; }
            body { -webkit-print-color-adjust: exact; }
            .btn-print { display: none; } /* Sembunyikan tombol saat di-print */
        }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
        .container { max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; vertical-align: top; }
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #000; padding: 8px; }
        .data-table th { background-color: #f0f0f0 !important; }
        .text-center { text-align: center; }
        .status-badge { font-weight: bold; text-transform: uppercase; }
        .footer-ttd { width: 100%; margin-top: 40px; text-align: center; }
        .footer-ttd td { padding-top: 60px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>LAPORAN HASIL STOCK OPNAME</h2>
            <h3>TOKO PERALATAN FUBORU</h3>
        </div>

        <table class="info-table">
            <tr>
                <td width="20%"><strong>No. Dokumen</strong></td>
                <td width="30%">: {{ $so->document_number }}</td>
                <td width="20%"><strong>Dibuat Oleh</strong></td>
                <td width="30%">: {{ $so->creator->name ?? 'Sistem' }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Opname</strong></td>
                <td>: {{ \Carbon\Carbon::parse($so->opname_date)->format('d F Y') }}</td>
                <td><strong>Status</strong></td>
                <td>: <span class="status-badge">{{ $so->status }}</span></td>
            </tr>
            @if($so->status === 'Rejected')
            <tr>
                <td><strong>Alasan Ditolak</strong></td>
                <td colspan="3" style="color: red;">: {{ $so->rejection_notes }}</td>
            </tr>
            @endif
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Rak</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Qty Sistem</th>
                    <th class="text-center">Qty Fisik</th>
                    <th class="text-center">Selisih</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($so->details as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detail->rak->kode_rak ?? '-' }}</td>
                    <td>{{ $detail->product->name ?? '-' }}</td>
                    <td class="text-center">{{ $detail->system_qty }}</td>
                    <td class="text-center">{{ $detail->physical_qty ?? 0 }}</td>
                    <td class="text-center">
                        @if($detail->variance < 0)
                            <span style="color: red; font-weight: bold;">{{ $detail->variance }}</span>
                        @elseif($detail->variance > 0)
                            <span style="color: green; font-weight: bold;">+{{ $detail->variance }}</span>
                        @else
                            0
                        @endif
                    </td>
                    <td>{{ $detail->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <table class="footer-ttd">
            <tr>
                <td width="50%">
                    Disiapkan Oleh,<br><br><br><br>
                    ( {{ $so->creator->name ?? 'Staff Gudang' }} )
                </td>
                <td width="50%">
                    Diperiksa Oleh,<br><br><br><br>
                    ( {{ $so->approver->name ?? 'Manager' }} )
                </td>
            </tr>
        </table>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
