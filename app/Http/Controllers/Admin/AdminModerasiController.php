<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jasa;
use App\Models\Notifikasi;

class AdminModerasiController extends Controller
{
    public function index()
    {
        $jasa = Jasa::with('user')->where('status', 'pending')->get();
        return view('admin.moderasi.index', compact('jasa'));
    }

    public function setujui(Jasa $jasa)
    {
        $jasa->update(['status' => 'aktif']);

        Notifikasi::create([
            'user_id' => $jasa->user_id,
            'pesan'   => 'Jasa "' . $jasa->judul . '" Anda telah disetujui admin dan kini tampil di platform.',
            'tipe'    => 'moderation',
        ]);

        return back()->with('success', 'Jasa disetujui.');
    }

    public function tolak(Jasa $jasa)
    {
        $jasa->delete();
        return back()->with('success', 'Jasa ditolak dan dihapus.');
    }
}