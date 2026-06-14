<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InboundController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\PublicScanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\OutboundController;
use App\Http\Controllers\StockOpnameController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Route Publik untuk Scan QR Produk
Route::get('/scan/produk/{token}', [PublicScanController::class, 'show'])->name('scan.produk');

// Halaman Form Login
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Halaman yang bisa diakses semua yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/tutorial', function () {
        return view('tutorial');
    })->name('tutorial');
    Route::get('/uat', function () {
        return view('uat');
    })->name('uat');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==========================================
    // 1. KHUSUS ADMIN (User Management & Setting)
    // ==========================================
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    });

    // ==========================================
    // 2. ADMIN & MANAGER (Reporting/Eksekutif)
    // ==========================================
    Route::middleware(['role:Admin,Manager'])->group(function () {
        Route::resource('templates', App\Http\Controllers\DocumentTemplateController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // ==========================================
    // 3. KHUSUS GUDANG & PRODUKSI (Admin, Manager, Staff Gudang, Staff QC)
    // ==========================================
    Route::middleware(['role:Manager,Staff Gudang,Staff QC'])->group(function () {

        Route::resource('units', UnitController::class);
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', App\Http\Controllers\SupplierController::class);

        // QR Code & Print Label
        Route::get('print-qr/product/{product_id}', [QrController::class, 'printProductQr'])->name('qr.print');
        Route::get('product/{id}/print-label', [QrController::class, 'printProductQr'])->name('product.print_label');

        // Modul Inbound & QC (Dilihat oleh Gudang untuk naruh barang, diproses oleh QC)
        Route::get('inbound/get-reference-data', [InboundController::class, 'getReferenceData'])->name('inbound.getReference');
        Route::get('inbound/{id}/report', [InboundController::class, 'printReport'])->name('inbound.printReport');

        // PERBAIKAN: Ubah name('inbound.qc.store') menjadi name('inbound.qc')
        Route::post('inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc');

        Route::resource('inbound', InboundController::class);

        // --- MANAJEMEN INVENTARIS ---
        Route::resource('rak', App\Http\Controllers\RakController::class);

        Route::prefix('stock-opname')->name('stock_opname.')->group(function () {
            Route::get('/', [StockOpnameController::class, 'index'])->name('index');
            Route::get('/create', [StockOpnameController::class, 'create'])->name('create');
            Route::post('/', [StockOpnameController::class, 'store'])->name('store');
            Route::get('/{id}/pdf', [StockOpnameController::class, 'downloadPdf'])->name('pdf');
            Route::get('/{id}', [StockOpnameController::class, 'show'])->name('show');
            Route::post('/{id}/count', [StockOpnameController::class, 'storeCount'])->name('storeCount');
            Route::post('/{id}/approve', [StockOpnameController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [StockOpnameController::class, 'reject'])->name('reject');
        });

        Route::post('outbound/{id}/confirm-picking', [OutboundController::class, 'confirmPicking'])->name('outbound.confirm-picking');
        Route::post('outbound/{id}/confirm-shipping', [OutboundController::class, 'confirmShipping'])->name('outbound.confirm-shipping');
        Route::get('outbound/{id}/print', [OutboundController::class, 'printDeliveryNote'])->name('outbound.print');
        Route::resource('outbound', OutboundController::class);

        // --- ENGINEERING & PLAN (PRODUKSI) ---
        Route::post('bom/{id}/toggle', [App\Http\Controllers\BomController::class, 'toggleActive'])->name('bom.toggle');
        Route::post('bom/{id}/duplicate', [App\Http\Controllers\BomController::class, 'duplicate'])->name('bom.duplicate');
        Route::resource('bom', App\Http\Controllers\BomController::class);

        Route::get('mps/mrp-calculation', [App\Http\Controllers\MpsController::class, 'calculateMrp'])->name('mps.calculate');
        Route::resource('mps', App\Http\Controllers\MpsController::class);

        Route::post('work-orders/{id}/progress', [App\Http\Controllers\WorkOrderController::class, 'reportProgress'])->name('work-orders.progress');
        Route::post('work-orders/{id}/start', [App\Http\Controllers\WorkOrderController::class, 'startProduction'])->name('work-orders.start');
        Route::post('work-orders/{id}/finish', [App\Http\Controllers\WorkOrderController::class, 'finishProduction'])->name('work-orders.finish');
        Route::post('work-orders/{id}/cancel', [App\Http\Controllers\WorkOrderController::class, 'cancelProduction'])->name('work-orders.cancel');
        Route::resource('work-orders', App\Http\Controllers\WorkOrderController::class);

        // --- PROCUREMENT (PO & SURAT JALAN) ---
        Route::get('po/smart-create', [\App\Http\Controllers\PurchaseOrderController::class, 'smartCreate'])->name('po.smart_create');
        Route::post('po/smart-store', [\App\Http\Controllers\PurchaseOrderController::class, 'smartStore'])->name('po.smart_store');
        Route::post('po/{id}/resubmit', [App\Http\Controllers\PurchaseOrderController::class, 'resubmit'])->name('po.resubmit');
        Route::post('po/{id}/payment', [App\Http\Controllers\PurchaseOrderController::class, 'updatePayment'])->name('po.payment');
        Route::post('po/{id}/approve', [App\Http\Controllers\PurchaseOrderController::class, 'approve'])->name('po.approve');
        Route::post('po/{id}/completed', [App\Http\Controllers\PurchaseOrderController::class, 'markCompleted'])->name('po.completed');
        Route::post('po/bulk-cancel', [App\Http\Controllers\PurchaseOrderController::class, 'bulkCancel'])->name('po.bulk_cancel');
        Route::get('po/{id}/print', [App\Http\Controllers\PurchaseOrderController::class, 'print'])->name('po.print');
        Route::resource('po', App\Http\Controllers\PurchaseOrderController::class);

        Route::get('surat-jalan/get-po', [\App\Http\Controllers\SuratJalanController::class, 'getPoBySupplier'])->name('surat_jalan.getPo');
        Route::post('surat-jalan/{id}/complete', [\App\Http\Controllers\SuratJalanController::class, 'complete'])->name('surat_jalan.complete');
        Route::post('surat-jalan/{id}/cancel', [\App\Http\Controllers\SuratJalanController::class, 'cancel'])->name('surat_jalan.cancel');
        Route::resource('surat-jalan', \App\Http\Controllers\SuratJalanController::class)->names('surat_jalan');
    });

    // ==========================================
    // 4. AKSES EKSKLUSIF MANAJER (Pusat Approval)
    // ==========================================
    Route::middleware(['role:Manager'])->group(function () {
        Route::get('/approval', [App\Http\Controllers\ApprovalController::class, 'index'])->name('approval.index');
    });
});
