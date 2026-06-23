<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'kategori'       => 'required|string',
            'harga'          => 'required|numeric|min:0',
            'estimasi_waktu' => 'nullable|string',
            'maks_revisi'    => 'required|integer',
            'deskripsi'      => 'nullable|string',
            'portofolio'     => 'nullable|image|max:5120',
        ]);

        $path = null;
        if ($request->hasFile('portofolio')) {
            $path = $request->file('portofolio')->store('portofolio', 'public');
        }

        $status = $request->has('draft') ? 'draft' : 'pending';

        Jasa::create([
            'user_id'        => auth()->id(),
            'judul'          => $request->judul,
            'kategori'       => $request->kategori,
            'harga'          => $request->harga,
            'estimasi_waktu' => $request->estimasi_waktu,
            'maks_revisi'    => $request->maks_revisi,
            'deskripsi'      => $request->deskripsi,
            'portofolio'     => $path,
            'status'         => $status,
        ]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Jasa berhasil disimpan dan menunggu verifikasi admin.');
    }

    public function destroy(Jasa $jasa)
    {
        abort_if($jasa->user_id !== auth()->id(), 403);
        $jasa->delete();
        return back()->with('success', 'Jasa berhasil dihapus.');
    }
}