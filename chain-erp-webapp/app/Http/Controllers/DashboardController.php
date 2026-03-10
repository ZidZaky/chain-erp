<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        // Mengarah ke folder dashboard, file index.blade.php
        return view('dashboard.index');
    }
}
