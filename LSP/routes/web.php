<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VerifikasiAkunController;
use App\Http\Controllers\PMBController;
use App\Http\Controllers\Admin\VerifikasiPendaftaranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Admin\MahasiswaTerdaftarController;

Route::get('/', function () {
    return view('landing.index');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin/verifikasi')->name('admin.verifikasi.')->group(function () {
    Route::get('/', [VerifikasiAkunController::class, 'index'])->name('index');
    Route::post('/terima/{id}', [VerifikasiAkunController::class, 'terima'])->name('terima');
    Route::delete('/tolak/{id}', [VerifikasiAkunController::class, 'tolak'])->name('tolak');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pmb/form', [PMBController::class, 'create'])->name('pmb.form');
    Route::post('/pmb/submit', [PMBController::class, 'store'])->name('pmb.store');
    Route::get('/status-saya', [PMBController::class, 'status'])->name('user.status');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/verifikasi-pmb', [VerifikasiPendaftaranController::class, 'index'])->name('admin.verifikasipmb.index');
    Route::put('/verifikasi-pmb/{id}', [VerifikasiPendaftaranController::class, 'update'])->name('admin.verifikasipmb.update');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('pengumuman', PengumumanController::class);
});

Route::middleware(['auth', 'can:viewTerdaftar,App\Models\Mahasiswa'])->group(function () {
    Route::get('/admin/mahasiswa-terdaftar', [MahasiswaTerdaftarController::class, 'index'])
        ->name('admin.mahasiswa-terdaftar.index');
});
require __DIR__ . '/auth.php';
