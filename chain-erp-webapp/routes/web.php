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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Khusus Admin
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('templates', App\Http\Controllers\DocumentTemplateController::class);
        Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    });

    Route::middleware(['role:Admin,Manager'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // 2. Akses Semua Role (Admin, Manager, Staff Gudang, Staff QC)
    Route::middleware(['role:Admin,Manager,Staff Gudang,Staff QC'])->group(function () {
        // Master Data Umum
        Route::resource('units', UnitController::class);
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', App\Http\Controllers\SupplierController::class);

        // Inbound bisa dilihat QC dan Gudang
        Route::get('inbound/{id}/report', [InboundController::class, 'printReport'])->name('inbound.report');
        Route::get('inbound/get-reference-data', [InboundController::class, 'getReferenceData'])->name('inbound.getReference');
        Route::resource('inbound', InboundController::class);
        Route::post('inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc');
        Route::post('/inbound/{id}/process-qc', [InboundController::class, 'processQc'])->name('inbound.process-qc');
        Route::resource('inbound', InboundController::class);
        // qr sama cetak label
        Route::get('print-qr/product/{product_id}', [QrController::class, 'printProductQr'])->name('qr.print');

        Route::prefix('stock-opname')->name('stock_opname.')->group(function () {
            Route::get('/', [StockOpnameController::class, 'index'])->name('index');
            Route::get('/create', [StockOpnameController::class, 'create'])->name('create');
            Route::post('/', [StockOpnameController::class, 'store'])->name('store');
            Route::get('/{id}', [StockOpnameController::class, 'show'])->name('show');
            Route::post('/{id}/count', [StockOpnameController::class, 'storeCount'])->name('storeCount');
            Route::post('/{id}/approve', [StockOpnameController::class, 'approve'])->name('approve');
        });
    });

    // 3. Akses Khusus QC (Admin, Manager, Staff QC, staff gudang)
    Route::middleware(['role:Admin,Manager,Staff QC,Staff Gudang'])->group(function () {
        Route::post('inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc.store');
        Route::get('product/{id}/print-label', [QrController::class, 'printProductQr'])->name('product.print_label');
        Route::post('/inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc');
        Route::get('/inbound/{id}/print-report', [InboundController::class, 'printReport'])->name('inbound.printReport');

    });
    //nomer 2 ambek 3 gak podo ta wkwkwk (ojok disentuh, digabung malah error)

    //outbound
    Route::middleware(['auth', 'role:Admin,Manager,Staff Gudang'])->group(function () {
        Route::resource('outbound', OutboundController::class);
        Route::post('outbound/{id}/confirm-picking', [OutboundController::class, 'confirmPicking'])->name('outbound.confirm-picking');
        Route::post('outbound/{id}/confirm-shipping', [OutboundController::class, 'confirmShipping'])->name('outbound.confirm-shipping');
        Route::post('outbound/{id}/confirm-shipping', [\App\Http\Controllers\OutboundController::class, 'confirmShipping'])->name('outbound.confirm-shipping');
        Route::get('outbound/{id}/print', [\App\Http\Controllers\OutboundController::class, 'printDeliveryNote'])->name('outbound.print');
    });
    // 4. Akses Gudang, Produksi & Procurement (Admin, Manager, Staff Gudang)
    Route::middleware(['role:Admin,Manager,Staff Gudang'])->group(function () {

        Route::get('po/smart-create', [\App\Http\Controllers\PurchaseOrderController::class, 'smartCreate'])->name('po.smart_create');
        Route::post('po/smart-store', [\App\Http\Controllers\PurchaseOrderController::class, 'smartStore'])->name('po.smart_store');
        // Rute untuk Resubmit (Kirim Ulang Revisi) dan Update Pembayaran
        Route::post('po/{id}/resubmit', [App\Http\Controllers\PurchaseOrderController::class, 'resubmit'])->name('po.resubmit');
        Route::post('po/{id}/payment', [App\Http\Controllers\PurchaseOrderController::class, 'updatePayment'])->name('po.payment');

        // Master Data Khusus Gudang
        Route::resource('rak', App\Http\Controllers\RakController::class);

        // Work Orders (SPK)
        Route::post('work-orders/{id}/progress', [App\Http\Controllers\WorkOrderController::class, 'reportProgress'])->name('work-orders.progress');
        Route::resource('work-orders', App\Http\Controllers\WorkOrderController::class);
        Route::post('work-orders/{id}/start', [App\Http\Controllers\WorkOrderController::class, 'startProduction'])->name('work-orders.start');
        Route::post('work-orders/{id}/finish', [App\Http\Controllers\WorkOrderController::class, 'finishProduction'])->name('work-orders.finish');
        Route::post('work-orders/{id}/cancel', [App\Http\Controllers\WorkOrderController::class, 'cancelProduction'])->name('work-orders.cancel');

        // BOM
        Route::post('bom/{id}/duplicate', [App\Http\Controllers\BomController::class, 'duplicate'])->name('bom.duplicate');
        Route::resource('bom', App\Http\Controllers\BomController::class);

        // MPS
        Route::get('mps/mrp-calculation', [App\Http\Controllers\MpsController::class, 'calculateMrp'])->name('mps.calculate');
        Route::resource('mps', App\Http\Controllers\MpsController::class);

        // Purchase Order (PO)
        Route::resource('po', App\Http\Controllers\PurchaseOrderController::class);
        Route::post('po/{id}/approve', [App\Http\Controllers\PurchaseOrderController::class, 'approve'])->name('po.approve');
        Route::post('po/{id}/completed', [App\Http\Controllers\PurchaseOrderController::class, 'markCompleted'])->name('po.completed');
        Route::get('po/{id}/print', [App\Http\Controllers\PurchaseOrderController::class, 'print'])->name('po.print');
        Route::post('po/bulk-cancel', [App\Http\Controllers\PurchaseOrderController::class, 'bulkCancel'])->name('po.bulk_cancel');

        Route::post('surat-jalan/{id}/complete', [\App\Http\Controllers\SuratJalanController::class, 'complete'])->name('surat_jalan.complete');
        Route::post('surat-jalan/{id}/cancel', [\App\Http\Controllers\SuratJalanController::class, 'cancel'])->name('surat_jalan.cancel');
        Route::resource('surat-jalan', \App\Http\Controllers\SuratJalanController::class)->names('surat_jalan');
    });
});
