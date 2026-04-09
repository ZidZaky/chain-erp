<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Label - {{ $product->sku }}</title>
    <style>
        @page {
            size: 80mm 80mm;
            margin: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            text-align: center;
            padding: 10px;
        }

        .label-container {
            border: 1px dashed #ccc;
            padding: 15px;
            height: 100%;
        }

        .sku {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-name {
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .footer {
            font-size: 0.7rem;
            color: #555;
            margin-top: 10px;
        }
    </style>
</head>

<body onload="window.print()">
    <div class="label-container">
        <div class="sku">{{ $product->sku }}</div>
        <hr>
        <div style="margin: 15px 0;">
            {!! QrCode::size(180)->generate($urlScan) !!}
        </div>
        <div class="product-name fw-bold">{{ $product->name }}</div>
        <div class="footer">
            FUBORU WMS - MASTER LABEL
        </div>
    </div>
</body>

</html>
