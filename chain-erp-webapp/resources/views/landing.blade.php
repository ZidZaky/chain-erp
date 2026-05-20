<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chain ERP - Smart Manufacturing & Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script>
        (function(m, a, z, e) {
            var s, t, u, v;
            try {
                t = m.sessionStorage.getItem('maze-us');
            } catch (err) {}

            if (!t) {
                t = new Date().getTime();
                try {
                    m.sessionStorage.setItem('maze-us', t);
                } catch (err) {}
            }

            u = document.currentScript || (function() {
                var w = document.getElementsByTagName('script');
                return w[w.length - 1];
            })();
            v = u && u.nonce;

            s = a.createElement('script');
            s.src = z + '?apiKey=' + e;
            s.async = true;
            if (v) s.setAttribute('nonce', v);
            a.getElementsByTagName('head')[0].appendChild(s);
            m.mazeUniversalSnippetApiKey = e;
        })(window, document, 'https://snippet.maze.co/maze-universal-loader.js', '3c399838-7f22-4b63-ad21-3754f8a791cf');
    </script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 800;
            color: #2c3e50;
            letter-spacing: 1px;
        }

        .navbar-brand span {
            color: #3498db;
        }

        /* Hero Section Styling */
        .hero-section {
            padding: 120px 0 80px;
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            color: white;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-title span {
            color: #3498db;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            color: #bdc3c7;
            margin-bottom: 40px;
        }

        /* Features Section */
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #eee;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border-color: #3498db;
        }

        .feature-icon {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 20px;
        }

        .feature-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .feature-desc {
            color: #7f8c8d;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background-color: #1a252f;
            color: #bdc3c7;
            padding: 30px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand" href="#">ERP <span>CHAIN</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item me-3">
                        <a class="nav-link text-dark fw-medium" href="#features">Fitur Sistem</a>
                    </li>
                    <li class="nav-item">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">Ke Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary px-4 fw-bold rounded-pill shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk (Login)
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 pe-lg-5 mb-5 mb-lg-0">
                    <h1 class="hero-title">Digitalisasi <span>Manufaktur</span> & Perencanaan Produksi</h1>
                    <p class="hero-subtitle">Sistem Enterprise Resource Planning (ERP) terintegrasi untuk mengelola Bill
                        of Materials, kalkulasi MRP, inventory gudang, dan otomatisasi Purchase Order di
                        lingkungan Toko Peralatan Chain.</p>

                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}"
                            class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow">Mulai Bekerja</a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4 fw-bold rounded-pill">Pelajari
                            Fitur</a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="bg-white p-4 rounded-4 shadow-lg position-relative" style="transform: rotate(2deg);">
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <div class="fw-bold text-dark"><i class="bi bi-graph-up-arrow text-primary"></i> MRP Engine
                                Aktif</div>
                            <span class="badge bg-success">System Online</span>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="bg-light p-3 rounded text-center"><i
                                        class="bi bi-box-seam fs-3 text-warning"></i><br><small
                                        class="text-muted fw-bold">Stock Terkontrol</small></div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-3 rounded text-center"><i
                                        class="bi bi-diagram-3 fs-3 text-info"></i><br><small
                                        class="text-muted fw-bold">Bill Of Materials Terpusat</small></div>
                            </div>
                        </div>
                        <div
                            class="bg-primary bg-opacity-10 p-3 rounded text-start border border-primary border-opacity-25">
                            <small class="text-primary fw-bold">⚡ Notifikasi Otomatis</small><br>
                            <span class="text-dark small">Peringatan shortage material dan generate Draft PO ke
                                supplier.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide">Modul Utama Sistem</h6>
                <h2 class="fw-bold text-dark">Solusi End-to-End Supply Chain</h2>
                <div class="mx-auto mt-3 bg-primary" style="height: 4px; width: 60px; border-radius: 2px;"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center">
                        <i class="bi bi-diagram-3 feature-icon"></i>
                        <h5 class="feature-title">Bill of Materials</h5>
                        <p class="feature-desc">Manajemen resep bahan baku dan versi komponen yang dibutuhkan untuk
                            menghasilkan satu unit Barang Jadi (Finished Good) dengan presisi.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center">
                        <i class="bi bi-cpu feature-icon"></i>
                        <h5 class="feature-title">MRP Calculation</h5>
                        <p class="feature-desc">Mesin kalkulator cerdas yang membandingkan Jadwal Produksi (MPS) dengan
                            stok gudang untuk menemukan shortage / kekurangan material (Netting).</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center">
                        <i class="bi bi-cart-check feature-icon"></i>
                        <h5 class="feature-title">Procurement & PO</h5>
                        <p class="feature-desc">Otomatisasi pembuatan Draft Purchase Order ke Supplier berdasar hasil
                            MRP, dilengkapi sistem Approval berlapis oleh Manager.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card text-center">
                        <i class="bi bi-boxes feature-icon"></i>
                        <h5 class="feature-title">Inventory Management</h5>
                        <p class="feature-desc">Pencatatan Inbound, Outbound, dan Quality Control (QC) yang terintegrasi
                            langsung dengan master data penempatan rak di gudang.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} <strong>ERP Chain</strong>. Dikembangkan untuk Tugas Akhir /
                Skripsi.</p>
            <small class="text-muted">Modul Manufacturing Resource Planning (MRP)</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://api.useberry.com/integrations/liveUrl/scripts/useberryScript.js"></script>
</body>

</html>
