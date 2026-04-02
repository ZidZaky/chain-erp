<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Fuboru - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <style>
        body {
            overflow-x: hidden;
            background-color: #f8f9fa;
        }

        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #212529;
            color: white;
            transition: all 0.3s;
        }

        #page-content-wrapper {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .nav-link {
            color: rgba(255, 255, 255, .75);
            padding: 15px 20px;
        }

        .nav-link:hover {
            color: white;
            background: #343a40;
        }

        .nav-link.active {
            color: white;
            background: #0d6efd;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <div id="sidebar-wrapper">
            <div class="p-4 fs-4 fw-bold text-center border-bottom border-secondary">ERP FUBORU</div>

            <div class="nav flex-column mt-2 mb-auto overflow-y-auto" style="max-height: calc(100vh - 160px);">
                <a href="/dashboard" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>

                @if (auth()->user()->role == 'Admin')
                    <a href="{{ route('users.index') }}"
                        class="nav-link {{ Request::is('users*') ? 'active' : '' }}">Manajemen User</a>
                @endif

                @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff Gudang']))
                    <a href="{{ route('rak.index') }}" class="nav-link {{ Request::is('rak*') ? 'active' : '' }}">
                        Master Lokasi Rak
                    </a>
                    <a href="{{ route('inbound.index') }}"
                        class="nav-link {{ Request::is('inbound*') ? 'active' : '' }}">
                        Penerimaan (Inbound)
                    </a>
                    <a href="{{ route('bom.index') }}" class="nav-link {{ Request::is('bom*') ? 'active' : '' }}">Master
                        BOM (Resep)</a>
                    <a href="{{ route('mps.index') }}"
                        class="nav-link {{ Request::is('mps*') ? 'active' : '' }}">Rencana Produksi (MPS)</a>
                    <a href="{{ route('po.index') }}"
                        class="nav-link {{ Request::is('po*') ? 'active' : '' }}">Purchase Order (PO)</a>
                    <a href="{{ route('suppliers.index') }}"
                        class="nav-link {{ Request::is('suppliers*') ? 'active' : '' }}">Manajemen Supplier</a>
                @endif

                @if (in_array(auth()->user()->role, ['Admin', 'Manager', 'Staff']))
                    <a href="{{ route('products.index') }}"
                        class="nav-link {{ Request::is('products*') ? 'active' : '' }}">Master Material/Produk</a>
                    <a href="{{ route('units.index') }}"
                        class="nav-link {{ Request::is('units*') ? 'active' : '' }}">Master
                        Satuan (UoM)</a>
                @endif
            </div>

            <div class="p-3 border-top border-secondary mt-auto ">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="nav-link text-danger border-0 bg-transparent w-100 text-start fw-bold">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3 shadow-sm">
                <div class="container-fluid">
                    <span class="navbar-text">User: <strong>{{ auth()->user()->name }}</strong>
                        ({{ auth()->user()->role }})</span>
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
