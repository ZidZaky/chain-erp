<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Tidak Ditemukan - Chain ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-container {
            max-width: 550px;
            width: 100%;
            padding: 20px;
        }

        .card-main {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: white;
            overflow: hidden;
            text-align: center;
            padding: 40px 30px;
        }

        .icon-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #fee2e2;
            color: #dc3545;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 48px;
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="card-main">
            <div class="icon-circle">
                <i class="bi bi-qr-code-scan"></i>
            </div>
            <h3 class="fw-bold text-dark mb-2">Produk Tidak Ditemukan</h3>
            <p class="text-muted mb-4">Kode QR atau token yang Anda pindai tidak valid atau belum terdaftar dalam sistem Chain-ERP.</p>
            <div class="alert alert-light border small text-muted text-break mb-4">
                <strong>Token:</strong> {{ $token ?? '-' }}
            </div>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-house me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>

</html>

