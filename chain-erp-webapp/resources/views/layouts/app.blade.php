<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP CHAIN - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f6f9;
            /* Warna background sedikit lebih lembut */
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            /* Diperlebar sedikit untuk ruang icon */
            position: fixed;
            background-color: #2c3e50;
            /* Warna dark blue elegan */
            color: #ecf0f1;
            transition: all 0.3s;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
        }

        /* Styling untuk Kategori / Label Menu */
        .sidebar-heading {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #95a5a6;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            padding-left: 20px;
            font-weight: 600;
        }

        .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #3498db;
            /* Garis biru saat hover */
            padding-left: 16px;
        }

        .nav-link.active {
            color: #ffffff;
            background: #3498db;
            /* Warna biru aktif */
            border-left: 4px solid #2980b9;
            padding-left: 16px;
            font-weight: 500;
        }

        .brand-logo {
            letter-spacing: 2px;
            background-color: #1a252f;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div id="sidebar-wrapper" class="d-flex flex-column">
            <div class="p-4 fs-4 fw-bold text-center brand-logo">ERP CHAIN</div>

            <div class="nav flex-column mt-3 mb-auto overflow-y-auto" style="max-height: calc(100vh - 160px);">

                <a href="/dashboard" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if (auth()->user()->role == 'Admin')
                    <div class="sidebar-heading">Administrator</div>
                    <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Manajemen User
                    </a>
                    <a href="{{ route('templates.index') }}"
                        class="nav-link {{ Request::is('templates*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> Template Dokumen
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff']))
                    <div class="sidebar-heading">Master Data</div>
                    <a href="{{ route('products.index') }}"
                        class="nav-link {{ Request::is('products*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Material & Produk
                    </a>
                    <a href="{{ route('units.index') }}" class="nav-link {{ Request::is('units*') ? 'active' : '' }}">
                        <i class="bi bi-rulers"></i> Satuan (UoM)
                    </a>
                    <a href="{{ route('rak.index') }}" class="nav-link {{ Request::is('rak*') ? 'active' : '' }}">
                        <i class="bi bi-grid-3x3"></i> Lokasi Rak
                    </a>
                    <a href="{{ route('suppliers.index') }}"
                        class="nav-link {{ Request::is('suppliers*') ? 'active' : '' }}">
                        <i class="bi bi-truck"></i> Data Supplier
                    </a>
                @endif

                @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff Gudang']))
                    <div class="sidebar-heading">Engineering & Plan</div>
                    <a href="{{ route('bom.index') }}" class="nav-link {{ Request::is('bom*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i> Master BOM (Resep)
                    </a>
                    <a href="{{ route('mps.index') }}" class="nav-link {{ Request::is('mps*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Jadwal Produksi (MPS)
                    </a>

                    <div class="sidebar-heading">Procurement (Pembelian)</div>
                    <a href="{{ route('po.index') }}" class="nav-link {{ Request::is('po*') ? 'active' : '' }}">
                        <i class="bi bi-cart3"></i> Purchase Order (PO)
                    </a>

                    <div class="sidebar-heading">Warehouse (Gudang)</div>
                    <a href="{{ route('inbound.index') }}"
                        class="nav-link {{ Request::is('inbound*') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-down"></i> Inbound (Penerimaan)
                    </a>
                @endif
            </div>

            <div class="p-3 mt-auto" style="background-color: #1a252f;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="nav-link text-danger border-0 bg-transparent w-100 text-start fw-bold p-2">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3 shadow-sm sticky-top">
                <div class="container-fluid d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2"
                            style="width: 35px; height: 35px;">
                            {{ substr(auth()->user()->name, 0, 1) }} </div>
                        <span class="navbar-text me-3">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span class="badge bg-secondary ms-1">{{ auth()->user()->role }}</span>
                        </span>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>

</html>
