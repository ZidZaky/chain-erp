<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\InboundController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\PublicScanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =============================================================
// 1. AREA PUBLIK (TANPA LOGIN)
// =============================================================

// Halaman Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Route Scan QR - HARUS DI SINI AGAR BISA DIAKSES PUBLIK
Route::get('/scan/produk/{token}', [PublicScanController::class, 'show'])->name('scan.produk');

// Halaman Login
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =============================================================
// 2. AREA TERPROTEKSI (WAJIB LOGIN)
// =============================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- AKSES SEMUA ROLE (Admin, Manager, Staff Gudang, Staff QC) ---
    Route::middleware(['role:Admin,Manager,Staff Gudang,Staff QC'])->group(function () {

        // Master Data
        Route::resource('units', UnitController::class);
        Route::resource('products', ProductController::class);
        Route::resource('rak', App\Http\Controllers\RakController::class);

        // Inbound & Detail
        Route::resource('inbound', InboundController::class);

        // Route Cetak QR (Internal)
        Route::get('print-qr/product/{product_id}', [QrController::class, 'printProductQr'])->name('product.print-qr');

        // Produksi & BOM
        Route::resource('bom', App\Http\Controllers\BomController::class);
        Route::post('bom/{id}/duplicate', [App\Http\Controllers\BomController::class, 'duplicate'])->name('bom.duplicate');

        Route::resource('work-orders', App\Http\Controllers\WorkOrderController::class);
        Route::post('work-orders/{id}/start', [App\Http\Controllers\WorkOrderController::class, 'startProduction'])->name('work-orders.start');
        Route::post('work-orders/{id}/finish', [App\Http\Controllers\WorkOrderController::class, 'finishProduction'])->name('work-orders.finish');

        // Inventory & PO
        Route::resource('po', App\Http\Controllers\PurchaseOrderController::class);
        Route::resource('mps', App\Http\Controllers\MpsController::class);
    });

    // --- KHUSUS ADMIN ---
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('templates', App\Http\Controllers\DocumentTemplateController::class);
    });

    // --- KHUSUS EKSEKUSI QC (Admin, Manager, Staff QC) ---
    Route::middleware(['role:Admin,Manager,Staff QC'])->group(function () {
        Route::post('inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc.store');
    });

});
