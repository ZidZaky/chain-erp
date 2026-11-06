<div id="sidebar-wrapper">
    <div class="p-4 fs-4 fw-bold text-center brand-logo flex-shrink-0">
        ERP CHAIN
    </div>

    <div class="sidebar-menu w-100 mt-2">
        <a href="/dashboard" class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>

        @if (auth()->user()->role == 'Admin')
            <div class="sidebar-heading">Administrator</div>
            <a href="{{ route('users.index') }}" class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> <span>Manajemen User</span>
            </a>
        @endif

        {{-- MENU KHUSUS MANAJER: Hanya melihat dokumen, laporan, dan Pusat Approval --}}
        @if (auth()->user()->role == 'Manager')
            <div class="sidebar-heading">Pusat Otorisasi</div>
            <a href="{{ route('approval.index') }}" class="nav-link {{ Request::is('approval*') ? 'active' : '' }}">
                <i class="bi bi-check2-circle text-warning"></i> <span class="fw-bold">Pusat Approval</span>
            </a>

            <div class="sidebar-heading">Administrator</div>
            <a href="{{ route('templates.index') }}" class="nav-link {{ Request::is('templates*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> <span>Template Dokumen</span>
            </a>
            <div class="sidebar-heading">Reporting</div>
            <a href="{{ route('reports.index') }}" class="nav-link {{ Request::is('reports*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Export Laporan</span>
            </a>
        @endif

        {{-- MENU OPERASIONAL: Muncul di layar Manager, Staff Gudang, dan Staff QC --}}
        @if (in_array(auth()->user()->role, ['Manager', 'Staff Gudang', 'Staff QC']))
            <div class="sidebar-heading">Master Data</div>
            <a href="{{ route('products.index') }}" class="nav-link {{ Request::is('products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> <span>Material & Produk</span>
            </a>
            <a href="{{ route('units.index') }}" class="nav-link {{ Request::is('units*') ? 'active' : '' }}">
                <i class="bi bi-rulers"></i> <span>Satuan (UoM)</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ Request::is('suppliers*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> <span>Data Supplier</span>
            </a>

            <div class="sidebar-heading">Warehouse & QC</div>
            <a href="{{ route('inbound.index') }}" class="nav-link {{ Request::is('inbound*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down"></i> <span>Inbound & QC</span>
            </a>
            <div class="sidebar-heading">Inventory & Outbound</div>
            <a href="{{ route('rak.index') }}" class="nav-link {{ Request::is('rak*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3"></i> <span>Manajemen Inventaris</span>
            </a>
            <a href="{{ route('stock_opname.index') }}" class="nav-link {{ Request::is('stock-opname*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i> <span>Stock Opname (SO)</span>
            </a>
            <a href="{{ route('outbound.index') }}" class="nav-link {{ Request::is('outbound*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-up"></i> <span>Outbound (Kirim)</span>
            </a>

            <div class="sidebar-heading">Engineering & Plan</div>
            <a href="{{ route('bom.index') }}" class="nav-link {{ Request::is('bom*') ? 'active' : '' }}">
                <i class="bi bi-diagram-3"></i> <span>Bill Of Materials</span>
            </a>
            <a href="{{ route('mps.index') }}" class="nav-link {{ Request::is('mps*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i> <span>Jadwal Production</span>
            </a>
            <a href="{{ route('work-orders.index') }}" class="nav-link {{ Request::is('work-orders*') ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i> <span>Work Order (SPK)</span>
            </a>

            <div class="sidebar-heading">Procurement</div>
            <a href="{{ route('po.index') }}" class="nav-link {{ Request::is('po*') ? 'active' : '' }}">
                <i class="bi bi-cart3"></i> <span>Purchase Order (PO)</span>
            </a>
            <a href="{{ route('surat_jalan.index') }}" class="nav-link {{ Request::is('surat-jalan*') ? 'active' : '' }}">
                <i class="bi bi-truck-flatbed"></i> <span>Dokumen Penerimaan</span>
            </a>
        @endif

        <div class="sidebar-heading mt-3">Bantuan</div>
        <a href="{{ route('tutorial') }}" class="nav-link {{ Request::is('tutorial') ? 'active' : '' }}">
            <i class="bi bi-book"></i> <span>Panduan Penggunaan</span>
        </a>
    </div>

    <div class="p-3 w-100 flex-shrink-0" style="background-color: #1a252f; border-top: 1px solid #34495e;">
        <form action="{{ route('logout') }}" method="POST"
            onsubmit="let btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '<i class=\'bi bi-box-arrow-left\'></i> Keluar...';">
            @csrf
            <button type="submit" class="btn btn-outline-danger border-0 w-100 text-start fw-bold p-2 text-white"
                style="transition: 0.2s;">
                <i class="bi bi-power fs-5 me-2"></i> Keluar Sistem
            </button>
        </form>
    </div>
</div>
