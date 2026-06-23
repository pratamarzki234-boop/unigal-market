<?php

namespace App\Http\Controllers;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasi = auth()->user()->notifikasi()->latest()->get();
        return view('notifikasi.index', compact('notifikasi'));
    }

    public function tandaiSemua()
    {
        auth()->user()->notifikasi()->update(['dibaca' => true]);
        return back();
    }
}