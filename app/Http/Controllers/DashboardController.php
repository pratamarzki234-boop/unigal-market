<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'Semua');

        $query = Jasa::with('user')->where('status', 'aktif');

        if ($kategori !== 'Semua') {
            $query->where('kategori', $kategori);
        }

        $jasaList = $query->latest()->get();

        return view('dashboard', compact('jasaList', 'kategori'));
    }
}