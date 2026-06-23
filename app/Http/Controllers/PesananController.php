<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Jasa;
use App\Models\Ulasan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $user   = auth()->user();
        $filter = $request->get('filter', 'semua');

        $queryPesanan = Pesanan::with(['jasa.user', 'ulasan'])
            ->where('pembeli_id', $user->id);

        if ($filter !== 'semua') {
            $queryPesanan->where('status', $filter);
        }

        $pesananDibeli = $queryPesanan->latest()->get();
        $jasaSaya      = Jasa::where('user_id', $user->id)->latest()->get();

        return view('pesanan.index', compact('pesananDibeli', 'jasaSaya'));
    }

    public function store(Request $request)
    {
        $jasa = Jasa::findOrFail($request->jasa_id);

        // Cegah pesan jasa sendiri
        if ($jasa->user_id === auth()->id()) {
            return back()->with('error', 'Tidak bisa memesan jasa milik sendiri.');
        }

        // Cegah pesan jasa yang sama dua kali (kalau masih menunggu)
        $sudahPesan = Pesanan::where('pembeli_id', auth()->id())
            ->where('jasa_id', $jasa->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($sudahPesan) {
            return back()->with('error', 'Kamu sudah memesan jasa ini dan masih menunggu.');
        }

        Pesanan::create([
            'pembeli_id' => auth()->id(),
            'jasa_id'    => $jasa->id,
            'harga'      => $jasa->harga,
            'status'     => 'menunggu',
        ]);

        Notifikasi::create([
            'user_id' => $jasa->user_id,
            'pesan'   => 'Ada pemesan baru untuk jasa "<strong>' . $jasa->judul . '</strong>" dari ' . auth()->user()->name . '.',
            'tipe'    => 'order',
        ]);

        return back()->with('success', 'Pesanan berhasil dibuat!');
    }

    public function selesai(Pesanan $pesanan)
    {
        // Pastikan hanya pembeli atau penyedia jasa yang bisa tandai selesai
        $isPembeli  = $pesanan->pembeli_id === auth()->id();
        $isPenyedia = $pesanan->jasa->user_id === auth()->id();

        abort_if(!$isPembeli && !$isPenyedia, 403);

        $pesanan->update(['status' => 'selesai']);

        // Notif ke pihak lain
        $notifTarget = $isPembeli ? $pesanan->jasa->user_id : $pesanan->pembeli_id;
        $namaPenandai = auth()->user()->name;

        Notifikasi::create([
            'user_id' => $notifTarget,
            'pesan'   => '<strong>' . $namaPenandai . '</strong> menandai pesanan "<strong>' . $pesanan->jasa->judul . '</strong>" sebagai selesai.',
            'tipe'    => 'order',
        ]);

        return back()->with('success', 'Pesanan ditandai selesai.');
    }

    public function rating(Request $request, Pesanan $pesanan)
    {
        // Hanya pembeli yang bisa beri rating
        abort_if($pesanan->pembeli_id !== auth()->id(), 403);

        // Pastikan pesanan sudah selesai
        abort_if($pesanan->status !== 'selesai', 403);

        // Cegah rating ganda
        if ($pesanan->ulasan) {
            return back()->with('error', 'Kamu sudah memberikan ulasan untuk pesanan ini.');
        }

        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        Ulasan::create([
            'pesanan_id' => $pesanan->id,
            'pemberi_id' => auth()->id(),
            'jasa_id'    => $pesanan->jasa_id,
            'rating'     => $request->rating,
            'komentar'   => $request->komentar,
        ]);

        // Update rata-rata rating di tabel jasa
        $avgRating = Ulasan::where('jasa_id', $pesanan->jasa_id)->avg('rating');
        $pesanan->jasa->update(['rating' => round($avgRating, 1)]);

        // Notif ke penyedia
        Notifikasi::create([
            'user_id' => $pesanan->jasa->user_id,
            'pesan'   => 'Jasa "<strong>' . $pesanan->jasa->judul . '</strong>" mendapat ulasan bintang ' . $request->rating . ' dari ' . auth()->user()->name . '.',
            'tipe'    => 'review',
        ]);

        return back()->with('success', 'Terima kasih, ulasan berhasil dikirim!');
    }
}