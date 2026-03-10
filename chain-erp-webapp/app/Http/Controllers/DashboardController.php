<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Rak;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $user = auth()->user();

        // Jika user adalah Staff Gudang, hitung statistik dari database
        if ($user->role == 'Staff Gudang') {
            $totalRak = Rak::count();
            $rakTersedia = Rak::where('status', 'Tersedia')->count();
            $rakPenuh = Rak::where('status', 'Penuh')->count();
            $rakMaintenance = Rak::where('status', 'Maintenance')->count();

            return view('dashboard.gudang', compact(
                'totalRak',
                'rakTersedia',
                'rakPenuh',
                'rakMaintenance'
            ));
        }
        // Mengarah ke folder dashboard, file index.blade.php
        return view('dashboard.index');
    }
}
