<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP CHAIN - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- GLOBAL STYLING --- */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .table {
            vertical-align: middle;
        }

        .table-hover tbody tr {
            transition: background-color 0.2s ease;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
        }

        .badge {
            border-radius: 6px;
            padding: 0.5em 0.7em;
        }

        /* --- DESKTOP SIDEBAR & LAYOUT STYLING --- */
        #sidebar-wrapper {
            height: 100vh;
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #2c3e50;
            color: #ecf0f1;
            transition: all 0.3s ease-in-out;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            z-index: 1050;
            display: flex;
            flex-direction: column;
        }

        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            transition: all 0.3s ease-in-out;
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- STYLING ISI SIDEBAR --- */
        .brand-logo {
            color: #ffffff;
            font-weight: 800;
            letter-spacing: 2px;
            background-color: #1a252f;
        }

        .sidebar-menu {
            overflow-y: auto;
            overflow-x: hidden;
            flex-grow: 1;
            height: 0;
            padding-bottom: 20px;
        }

        .sidebar-heading {
            padding: 15px 20px 5px 20px;
            font-size: 0.7rem;
            color: #7f8c8d;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-menu .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-menu .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #3498db;
            padding-left: 16px;
        }

        .sidebar-menu .nav-link.active {
            color: #ffffff;
            background: #3498db;
            border-left: 4px solid #2980b9;
            padding-left: 16px;
            font-weight: 600;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }

        /* --- MOBILE RESPONSIVE STYLING --- */
        .mobile-header {
            display: none;
        }

        #sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            backdrop-filter: blur(2px);
        }

        /* --- NOTIFICATION DROPDOWN STYLING --- */
        .notification-dropdown {
            width: 320px;
            padding: 0;
            border-radius: 10px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .notification-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 10px 10px 0 0;
        }

        .notification-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s ease;
            text-decoration: none;
            display: block;
        }

        .notification-item:hover {
            background-color: #f8fafc;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 12px;
            flex-shrink: 0;
        }

        @media (max-width: 768px) {
            #sidebar-wrapper {
                left: -260px;
            }

            #sidebar-wrapper.mobile-show {
                left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-header {
                display: flex;
                height: 60px;
                background-color: #1a252f;
                color: white;
                align-items: center;
                justify-content: space-between;
                padding: 0 20px;
                position: sticky;
                top: 0;
                z-index: 1030;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            }

            .desktop-topbar {
                display: none !important;
            }

            #sidebar-overlay.active {
                display: block;
            }
        }
    </style>
</head>

<body>
    <div class="mobile-header">
        <span class="fs-5 fw-bold tracking-wide">ERP CHAIN</span>
        <button class="btn btn-outline-light border-0 p-1" id="burgerBtn">
            <i class="bi bi-list fs-2"></i>
        </button>
    </div>

    <div id="sidebar-overlay"></div>

    <div class="d-flex">
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav
                class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3 shadow-sm sticky-top desktop-topbar">
                <div class="container-fluid d-flex justify-content-end align-items-center">

                    {{-- ========================================================== --}}
                    {{-- LOGIKA PENGHITUNG NOTIFIKASI REAL-TIME MENGGUNAKAN PHP --}}
                    {{-- ========================================================== --}}
                    @php
                        $userRole = auth()->user()->role ?? '';
                        $notifCount = 0;

                        // Variabel khusus Manager
                        $pendingPO = 0;
                        $pendingSO = 0;

                        // Variabel khusus Staff
                        $kritisRM = 0;
                        $telatPO = 0;
                        $telatSPK = 0;

                        if ($userRole == 'Manager') {
                            $pendingPO = \App\Models\PurchaseOrder::where('status', 'Submitted')->count();
                            $pendingSO = \App\Models\StockOpname::where('status', 'Need Approval')->count();
                            $notifCount = $pendingPO + $pendingSO;
                        } elseif (in_array($userRole, ['Staff Gudang', 'Staff QC'])) {
                            $kritisRM = \App\Models\Product::where('type', 'Raw Material')
                                ->whereColumn('stock_quantity', '<=', 'min_stock')->count();
                            $telatPO = \App\Models\PurchaseOrder::whereIn('status', ['Submitted', 'Approved', 'On Delivery'])
                                ->whereNotNull('expected_delivery_date')
                                ->whereRaw('DATE(expected_delivery_date) < CURDATE()')->count();
                            $telatSPK = \App\Models\WorkOrder::whereNotIn('status', ['Completed', 'Cancelled'])
                                ->whereNotNull('end_date')
                                ->whereRaw('DATE(end_date) < CURDATE()')->count();
                            $notifCount = $kritisRM + $telatPO + $telatSPK;
                        }
                    @endphp

                    <div class="nav-item dropdown me-4">
                        <a class="nav-link dropdown-toggle position-relative text-dark" href="#" id="notifDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 5px;">
                            <i class="bi bi-bell-fill fs-4 text-secondary"></i>
                            @if($notifCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow"
                                    style="font-size: 0.7rem; border: 2px solid white;">
                                    {{ $notifCount }}
                                    <span class="visually-hidden">notifikasi belum dibaca</span>
                                </span>
                            @endif
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown mt-2"
                            aria-labelledby="notifDropdown">
                            <li class="notification-header p-3 d-flex justify-content-between align-items-center">
                                <span class="fw-bold fs-6">Pusat Notifikasi</span>
                                <span class="badge bg-primary rounded-pill">{{ $notifCount }} Baru</span>
                            </li>

                            @if($notifCount == 0)
                                <li>
                                    <div class="text-center p-4 text-muted">
                                        <i class="bi bi-bell-slash fs-2 mb-2 d-block opacity-50"></i>
                                        <p class="mb-0 small">Belum ada aktivitas atau pemberitahuan baru.</p>
                                    </div>
                                </li>
                            @endif

                            @if($userRole == 'Manager')
                                @if($pendingPO > 0)
                                    <li>
                                        <a href="{{ route('approval.index') }}" class="notification-item d-flex">
                                            <div class="notification-icon bg-primary bg-opacity-10 text-primary">
                                                <i class="bi bi-cart-check-fill fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Approval Purchase
                                                    Order</h6>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Terdapat
                                                    <b>{{ $pendingPO }}</b> pengajuan PO baru yang menunggu ACC dari
                                                    Anda.</small>
                                            </div>
                                        </a>
                                    </li>
                                @endif

                                @if($pendingSO > 0)
                                    <li>
                                        <a href="{{ route('approval.index') }}" class="notification-item d-flex">
                                            <div class="notification-icon bg-success bg-opacity-10 text-success">
                                                <i class="bi bi-clipboard-check-fill fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Approval Stock
                                                    Opname</h6>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Terdapat
                                                    <b>{{ $pendingSO }}</b> rekonsiliasi SO fisik yang butuh otorisasi
                                                    Anda.</small>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                            @endif

                            @if(in_array($userRole, ['Staff Gudang', 'Staff QC']))
                                @if($kritisRM > 0)
                                    <li>
                                        <a href="{{ route('po.create') }}" class="notification-item d-flex">
                                            <div class="notification-icon bg-danger bg-opacity-10 text-danger">
                                                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Peringatan Stok
                                                    Kritis</h6>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Sebanyak
                                                    <b>{{ $kritisRM }}</b> material telah menyentuh batas stok minimum. Segera
                                                    buat PO baru!</small>
                                            </div>
                                        </a>
                                    </li>
                                @endif

                                @if($telatPO > 0)
                                    <li>
                                        <a href="{{ route('po.index') }}" class="notification-item d-flex">
                                            <div class="notification-icon bg-warning bg-opacity-10 text-warning">
                                                <i class="bi bi-truck fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Supplier
                                                    Terlambat (Overdue)</h6>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Ada
                                                    <b>{{ $telatPO }}</b> pesanan PO yang seharusnya sudah tiba hari
                                                    ini.</small>
                                            </div>
                                        </a>
                                    </li>
                                @endif

                                @if($telatSPK > 0)
                                    <li>
                                        <a href="{{ route('work-orders.index') }}" class="notification-item d-flex">
                                            <div class="notification-icon bg-info bg-opacity-10 text-info">
                                                <i class="bi bi-tools fs-5"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.85rem;">Produksi
                                                    Terlambat</h6>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Sebanyak
                                                    <b>{{ $telatSPK }}</b> SPK melewati target waktu penyelesaian dari jadwal
                                                    semula.</small>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                            @endif
                        </ul>
                    </div>
                    <div class="d-flex align-items-center border-start ps-3">
                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2"
                            style="width: 35px; height: 35px; font-weight: bold;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <span class="navbar-text">
                            <strong class="d-block lh-1 text-dark">{{ auth()->user()->name ?? 'User' }}</strong>
                            <small class="badge bg-secondary mt-1">{{ auth()->user()->role ?? 'Role' }}</small>
                        </span>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                        <div>
                            <strong>{{ session('error') }}</strong>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        document.getElementById('burgerBtn').addEventListener('click', function () {
            document.getElementById('sidebar-wrapper').classList.add('mobile-show');
            document.getElementById('sidebar-overlay').classList.add('active');
        });

        document.getElementById('sidebar-overlay').addEventListener('click', function () {
            document.getElementById('sidebar-wrapper').classList.remove('mobile-show');
            this.classList.remove('active');
        });
    </script>

    @stack('scripts')
</body>

</html>
