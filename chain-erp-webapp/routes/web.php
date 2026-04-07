<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\InboundController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Halaman Utama (Landing Page)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Halaman Form Login (Dipindah ke /login)
Route::get('/login', function () {
    // Jika user sudah login, arahkan langsung ke dashboard supaya tidak bisa buka form login lagi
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

    // Khusus Admin
    Route::middleware(['role:Admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Akses Manager & Staff (Termasuk Admin)
    Route::middleware(['role:Admin,Manager,Staff'])->group(function () {
        Route::resource('templates', App\Http\Controllers\DocumentTemplateController::class);
        Route::resource('units', UnitController::class);
        Route::resource('products', ProductController::class);
    });

    // Akses Manager & Staff Gudang (Termasuk Admin)
    Route::middleware(['role:Admin,Manager,Staff Gudang'])->group(function () {
        // Route untuk staff gudang
        Route::resource('rak', App\Http\Controllers\RakController::class);
        Route::resource('inbound', InboundController::class);
        Route::post('inbound/{id}/qc', [InboundController::class, 'processQc'])->name('inbound.qc.store');
        // Rute untuk SPK / Work Order (FR17 - FR21)
        Route::resource('work-orders', App\Http\Controllers\WorkOrderController::class);
        Route::post('work-orders/{id}/start', [App\Http\Controllers\WorkOrderController::class, 'startProduction'])->name('work-orders.start'); // FR19 Backflush
        Route::post('work-orders/{id}/finish', [App\Http\Controllers\WorkOrderController::class, 'finishProduction'])->name('work-orders.finish'); // FR19 Finish
        Route::post('work-orders/{id}/cancel', [App\Http\Controllers\WorkOrderController::class, 'cancelProduction'])->name('work-orders.cancel');
    });

    // Akses Manager & Staff QC (Termasuk Admin)
    Route::middleware(['role:Admin,Manager,Staff QC'])->group(function () {
        // Route untuk staff qc
    });

    Route::post('bom/{id}/duplicate', [App\Http\Controllers\BomController::class, 'duplicate'])->name('bom.duplicate'); // FR13
    Route::resource('bom', App\Http\Controllers\BomController::class); // Meliputi FR10, FR11, FR12

    Route::get('mps/mrp-calculation', [App\Http\Controllers\MpsController::class, 'calculateMrp'])->name('mps.calculate');
    Route::resource('mps', App\Http\Controllers\MpsController::class);

    // Rute untuk Supplier (FR22)
    Route::resource('suppliers', App\Http\Controllers\SupplierController::class);

    // Rute untuk Purchase Order (FR23 - FR27)
    Route::resource('po', App\Http\Controllers\PurchaseOrderController::class);
    Route::post('po/{id}/approve', [App\Http\Controllers\PurchaseOrderController::class, 'approve'])->name('po.approve'); // FR25
    Route::post('po/{id}/completed', [App\Http\Controllers\PurchaseOrderController::class, 'markCompleted'])->name('po.completed'); // FR27
    Route::get('po/{id}/print', [App\Http\Controllers\PurchaseOrderController::class, 'print'])->name('po.print'); // FR26
});
