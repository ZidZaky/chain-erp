<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Fuboru - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { overflow-x: hidden; }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #212529;
            color: white;
        }
        #page-content-wrapper {
            margin-left: 250px; /* Lebar sidebar */
            width: calc(100% - 250px);
        }
        .nav-link { color: rgba(255,255,255,.75); }
        .nav-link:hover { color: white; background: #343a40; }
        .nav-link.active { color: white; background: #0d6efd; }
    </style>
</head>
<body>
    <div class="d-flex">
        <div id="sidebar-wrapper" class="border-end">
            <div class="sidebar-heading p-4 fs-4 fw-bold">ERP FUBORU</div>
            <div class="list-group list-group-flush">
                <a href="/dashboard" class="nav-link p-3 {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>

                @if(auth()->user()->role == 'Admin')
                <a href="#" class="nav-link p-3">Manajemen User</a>
                @endif

                <a href="#" class="nav-link p-3">Master Material</a>
                <a href="#" class="nav-link p-3">Master Satuan (UoM)</a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-link p-3 text-danger border-0 bg-transparent w-100 text-start">Logout</button>
                </form>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom p-3">
                <div class="container-fluid">
                    <span class="navbar-text">Login sebagai: <strong>{{ auth()->user()->name }} ({{ auth()->user()->role }})</strong></span>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content') </div>
        </div>
    </div>
</body>
</html>
