<?php


use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminModerasiController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\ProfilController;

use App\Http\Controllers\FaqController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Jasa
    Route::get('/jasa/buat', function () {
        return view('jasa.create');
    })->name('jasa.create');
    Route::post('/jasa', [JasaController::class, 'store'])->name('jasa.store');
    Route::delete('/jasa/{jasa}', [JasaController::class, 'destroy'])->name('jasa.destroy');

    // Pesanan
Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
Route::post('/pesanan/{pesanan}/selesai', [PesananController::class, 'selesai'])->name('pesanan.selesai');
Route::post('/pesanan/{pesanan}/rating', [PesananController::class, 'rating'])->name('pesanan.rating');
    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/tandai-semua', [NotifikasiController::class, 'tandaiSemua'])->name('notifikasi.tandaiSemua');

    // Profil
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // FAQ (User)
    Route::get('/bantuan', [FaqController::class, 'index'])->name('faq.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Kelola User
    Route::get('/users', [AdminUserController::class, 'index'])
        ->name('users.index');
    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])
        ->name('users.toggle');

    // Moderasi
    Route::get('/moderasi', [AdminModerasiController::class, 'index'])
        ->name('moderasi.index');
    Route::post('/moderasi/{jasa}/setujui', [AdminModerasiController::class, 'setujui'])
        ->name('moderasi.setujui');
    Route::delete('/moderasi/{jasa}/tolak', [AdminModerasiController::class, 'tolak'])
        ->name('moderasi.tolak');

    // FAQ Admin
    Route::get('/faq', [AdminFaqController::class, 'index'])
        ->name('faq.index');
    Route::post('/faq', [AdminFaqController::class, 'store'])
        ->name('faq.store');
    Route::delete('/faq/{faq}', [AdminFaqController::class, 'destroy'])
        ->name('faq.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
