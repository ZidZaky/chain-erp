<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP CHAIN - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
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

        /* Sidebar Styling Enhancement */
        #sidebar-wrapper {
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
        }

        .sidebar-menu .nav-link {
            border-radius: 8px;
            margin: 0 12px 6px;
            color: #c0cde4;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            background-color: #e0f2fe;
            color: #1ea8ec;
            transform: translateX(4px);
        }

        .brand-logo {
            color: #ffffff;
            font-weight: 800;
            letter-spacing: 1px;
        }
    </style>
    <style>
        body {
            overflow-x: hidden;
            background-color: #f4f6f9;
        }

        /* --- DESKTOP SIDEBAR STYLING --- */
        #sidebar-wrapper {
            height: 100vh;
            /* UBAH: Gunakan height kaku 100vh agar tidak melebihi layar */
            width: 260px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #2c3e50;
            color: #ecf0f1;
            transition: all 0.3s ease-in-out;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            z-index: 1050;
        }

        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
            transition: all 0.3s ease-in-out;
            overflow-x: hidden;
            /* Mencegah konten utama slide ke samping */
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

        /* Styling Kategori Menu */
        .sidebar-heading {
            padding: 15px 20px 5px 20px;
            font-size: 0.7rem;
            color: #7f8c8d;
            text-transform: uppercase;
        }

        .nav-link {
            color: #bdc3c7;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            /* UBAH: Sembunyikan teks yang luber */
            text-overflow: ellipsis;
            /* UBAH: Tambahkan titik-titik jika teks terlalu panjang */
        }

        .sidebar-menu .nav-link {
            margin-bottom: 2px;
        }

        .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            /* Pastikan icon tidak menyusut */
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #3498db;
            padding-left: 16px;
        }

        .nav-link.active {
            color: #ffffff;
            background: #3498db;
            border-left: 4px solid #2980b9;
            padding-left: 16px;
            font-weight: 500;
        }

        .brand-logo {
            letter-spacing: 2px;
            background-color: #1a252f;
        }

        /* UBAH: Percantik Scrollbar di Sidebar agar terlihat rapi */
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
                <div class="container-fluid d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2"
                            style="width: 35px; height: 35px;">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <span class="navbar-text me-3">
                            <strong>{{ auth()->user()->name ?? 'User' }}</strong>
                            <span class="badge bg-secondary ms-1">{{ auth()->user()->role ?? 'Role' }}</span>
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

    <script>
        document.getElementById('burgerBtn').addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.add('mobile-show');
            document.getElementById('sidebar-overlay').classList.add('active');
        });

        document.getElementById('sidebar-overlay').addEventListener('click', function() {
            document.getElementById('sidebar-wrapper').classList.remove('mobile-show');
            this.classList.remove('active');
        });
    </script>

    @stack('scripts')

    <script type="text/javascript" src="https://api.useberry.com/integrations/liveUrl/scripts/useberryScript.js"></script>
</body>

</html>
