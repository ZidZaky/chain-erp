<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Produk - {{ $product->sku }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
            color: #333;
        }

        .main-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
        }

        .card-main {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: white;
            overflow: hidden;
        }

        .header-gradient {
            background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%);
            padding: 30px 20px;
            color: white;
            text-align: center;
        }

        .stok-circle {
            width: 120px;
            height: 120px;
            border: 5px solid #e9ecef;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: -60px auto 20px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .rak-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            transition: all 0.2s;
        }

        .rak-card:hover {
            border-color: #0d6efd;
            background: #f8fbff;
            transform: translateY(-2px);
        }

        .icon-box {
            width: 40px;
            height: 40px;
            background: #e7f0ff;
            color: #0d6efd;
            border-radius: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 15px;
        }
    </style>
</head>

<body>

    <div class="main-container">
        <div class="text-center mb-4 mt-3">
            <h3 class="fw-bold text-dark"><i class="fas fa-boxes text-primary me-2"></i>CHAIN ERP</h3>
            <p class="text-muted small text-uppercase fw-bold" style="letter-spacing: 1px;">Inventory Real-Time
                Monitoring</p>
        </div>

        <div class="card card-main">
            <div class="header-gradient">
                <span class="badge bg-white text-primary mb-2 px-3">{{ $product->sku }}</span>
                <h2 class="fw-bold mb-0">{{ $product->name }}</h2>
                <p class="opacity-75 mb-4">{{ $product->type }}</p>
            </div>

            <div class="card-body px-4 pb-4">
                <div class="stok-circle">
                    <small class="text-muted fw-bold" style="font-size: 0.7rem;">TOTAL STOK</small>
                    <span class="h2 fw-bold mb-0 text-primary">{{ number_format($totalStokGudang, 0) }}</span>
                    <small class="text-muted" style="font-size: 0.8rem;">{{ $product->unit->name ?? 'Unit' }}</small>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 border rounded text-center h-100 bg-light">
                            <small class="text-muted d-block mb-1">Status Inventori</small>
                            @if($totalStokGudang > $product->min_stock)
                                <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Stok Aman</span>
                            @else
                                <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Low
                                    Stock</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded text-center h-100 bg-light">
                            <small class="text-muted d-block mb-1">Minimum Stok</small>
                            <span class="fw-bold">{{ number_format($product->min_stock, 0) }}
                                {{ $product->unit->name ?? '' }}</span>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Lokasi Rak Penyimpanan
                </h5>

                @forelse($product->stok_rak as $stok)
                    <div class="rak-card p-3 mb-2 d-flex align-items-center shadow-sm">
                        <div class="icon-box">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <div class="flex-grow-1">
                            <span class="d-block fw-bold">{{ $stok->rak->nama_rak }}</span>
                            <small class="text-muted">{{ $stok->rak->lokasi }} · Kode: {{ $stok->rak->kode_rak }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary fs-6">{{ number_format($stok->qty, 0) }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 border rounded border-dashed">
                        <i class="fas fa-search mb-2 text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted mb-0">Produk belum dialokasikan ke rak manapun.</p>
                    </div>
                @endforelse

                <div class="mt-5 pt-3 border-top text-center">
                    <p class="text-muted small mb-0">Data diambil secara real-time pada:</p>
                    <span class="fw-bold text-dark">{{ date('d F Y - H:i') }} WIB</span>
                    <hr>
                    <p class="text-muted" style="font-size: 0.7rem;">&copy; PT Fuboru Indonesia - Warehouse Management
                        Module</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://api.useberry.com/integrations/liveUrl/scripts/useberryScript.js"></script>
</body>

</html>
