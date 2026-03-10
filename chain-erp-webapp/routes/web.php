<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;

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

// Halaman Login (Sekarang di folder auth)
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang bisa diakses semua yang sudah login
Route::middleware(['auth'])->group(function () {

    // Dashboard (Sekarang di folder dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Route lain (users, materials, units) kita matikan dulu
    // atau beri komentar sampai kita buat Controller-nya nanti.
});

Route::middleware(['role:Admin'])->group(function () {
    Route::resource('users', UserController::class);
});
