<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index()
    {
        // 1. Ambil data Purchase Order yang statusnya 'Submitted'
        $pendingPos = DB::table('purchase_orders')
            ->whereIn('status', ['Submitted']) // <-- INI YANG KITA PERBAIKI
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Ambil data Stock Opname yang statusnya 'Need Approval'
        $pendingSos = DB::table('stock_opnames')
            ->whereIn('status', ['Need Approval']) // <-- INI JUGA KITA PERBAIKI
            ->orderBy('created_at', 'desc')
            ->get();

        return view('approval.index', compact('pendingPos', 'pendingSos'));
    }
}
