<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Jasa;
use App\Models\Pesanan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUser      = User::where('role', 'mahasiswa')->count();
        $totalJasa      = Jasa::where('status', 'aktif')->count();
        $totalTransaksi = Pesanan::count();
        $pending        = Jasa::with('user')->where('status', 'pending')->get();

        return view('admin.dashboard',
            compact('totalUser', 'totalJasa', 'totalTransaksi', 'pending'));
    }
}