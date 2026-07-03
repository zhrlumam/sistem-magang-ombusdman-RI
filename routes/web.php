<?php

use App\Http\Controllers\Autentikasi\MasukController;
use App\Http\Controllers\Autentikasi\DaftarController;
use App\Http\Controllers\DasborController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/tentang', [BerandaController::class, 'tentang'])->name('tentang');
Route::get('/prosedur', [BerandaController::class, 'prosedur'])->name('prosedur');
Route::get('/cek-kuota', [BerandaController::class, 'kuota'])->name('kuota');
Route::get('/bantuan', [BerandaController::class, 'bantuan'])->name('bantuan');
Route::get('/kontak', [BerandaController::class, 'kontak'])->name('kontak');
Route::get('/pengumuman/{slug}', [BerandaController::class, 'pengumumanDetail'])->name('pengumuman.detail');

// Route untuk melayani file dari storage (pengganti symlink)
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);

    if (!file_exists($filePath)) {
        abort(404, 'File tidak ditemukan.');
    }

    return response()->file($filePath);
})->where('path', '.*')->name('storage.serve');

// Auth Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/masuk', [MasukController::class, 'index'])->name('login');
    Route::post('/masuk', [MasukController::class, 'prosesMasuk']);
    Route::get('/admin/login', [MasukController::class, 'masukAdmin'])->name('admin.login');
    Route::post('/admin/login', [MasukController::class, 'prosesMasukAdmin'])->name('admin.login.proses');
    Route::get('/daftar', [DaftarController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [DaftarController::class, 'register']);
});
Route::post('/logout', [MasukController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profil/lengkapi', [DasborController::class, 'setupProfile'])->name('profil.lengkapi');
    Route::post('/profil/lengkapi', [DasborController::class, 'storeProfile'])->name('profil.simpan');
    Route::get('/dasbor', [DasborController::class, 'index'])->name('dashboard');
    Route::get('/profil', [DasborController::class, 'profil'])->name('profil.saya');
    
    // Pendaftaran Magang
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/baru/{kuota_id}', [PendaftaranController::class, 'create'])->name('pendaftaran.baru');
    Route::post('/pendaftaran/simpan', [PendaftaranController::class, 'store'])->name('pendaftaran.simpan');
    Route::get('/pendaftaran/status', [PendaftaranController::class, 'statusPendaftaran'])->name('pendaftaran.status');
    Route::delete('/pendaftaran/{id}/tarik', [PendaftaranController::class, 'tarik'])->name('pendaftaran.tarik');
});

// === AREA ADMIN (Super Admin & Admin Seleksi) ===
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is_admin'])->group(function () {
    // Shared Dashboard
    Route::get('/dasbor', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    
    // Fitur Seleksi (Bisa diakses Admin & Super Admin)
    Route::get('/seleksi', [App\Http\Controllers\Admin\AdminController::class, 'seleksi'])->name('seleksi');
    Route::get('/seleksi/{id}', [App\Http\Controllers\Admin\AdminController::class, 'seleksiDetail'])->name('seleksi.detail');
    Route::post('/seleksi/{id}/proses', [App\Http\Controllers\Admin\AdminController::class, 'seleksiProses'])->name('seleksi.proses');
    Route::get('/pendaftaran', [App\Http\Controllers\Admin\AdminController::class, 'pendaftaran'])->name('pendaftaran');
    Route::get('/pendaftaran/{id}', [App\Http\Controllers\Admin\AdminController::class, 'seleksiDetail'])->name('pendaftaran.detail');
    Route::get('/export/pendaftaran/excel', [App\Http\Controllers\Admin\AdminController::class, 'exportExcel'])->name('pendaftaran.excel');
    Route::get('/export/pendaftaran/pdf', [App\Http\Controllers\Admin\AdminController::class, 'exportPdf'])->name('pendaftaran.pdf');
    Route::get('/sop', [App\Http\Controllers\Admin\AdminController::class, 'sop'])->name('sop');

    // Fitur Khusus Super Admin (Manajemen Sistem & Data Master)
    Route::middleware(['is_super_admin'])->group(function () {
        Route::get('/mahasiswa', [App\Http\Controllers\Admin\AdminController::class, 'mahasiswa'])->name('mahasiswa');
        Route::post('/mahasiswa/reset-password/{id}', [App\Http\Controllers\Admin\AdminController::class, 'mahasiswaResetPassword'])->name('mahasiswa.reset-password');
        Route::delete('/mahasiswa/{id}', [App\Http\Controllers\Admin\AdminController::class, 'mahasiswaHapus'])->name('mahasiswa.hapus');
        Route::delete('/pendaftaran/{id}', [App\Http\Controllers\Admin\AdminController::class, 'pendaftaranHapus'])->name('pendaftaran.hapus');
        
        // Manajemen Periode
        Route::get('/periode', [App\Http\Controllers\Admin\AdminController::class, 'periode'])->name('periode');
        Route::post('/periode', [App\Http\Controllers\Admin\AdminController::class, 'periodeSimpan'])->name('periode.simpan');
        Route::put('/periode/{id}', [App\Http\Controllers\Admin\AdminController::class, 'periodeUpdate'])->name('periode.update');
        Route::delete('/periode/{id}', [App\Http\Controllers\Admin\AdminController::class, 'periodeHapus'])->name('periode.hapus');



        Route::get('/notifikasi', [App\Http\Controllers\Admin\AdminController::class, 'notifikasi'])->name('notifikasi');
        Route::post('/notifikasi', [App\Http\Controllers\Admin\AdminController::class, 'notifikasiSimpan'])->name('notifikasi.simpan');
        Route::delete('/notifikasi/{id}', [App\Http\Controllers\Admin\AdminController::class, 'notifikasiHapus'])->name('notifikasi.hapus');
        Route::get('/pengguna', [App\Http\Controllers\Admin\AdminController::class, 'pengguna'])->name('pengguna');
        Route::post('/pengguna', [App\Http\Controllers\Admin\AdminController::class, 'penggunaSimpan'])->name('pengguna.simpan');
        Route::delete('/pengguna/{id}', [App\Http\Controllers\Admin\AdminController::class, 'penggunaHapus'])->name('pengguna.hapus');

        Route::get('/export/excel', [App\Http\Controllers\Admin\AdminController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [App\Http\Controllers\Admin\AdminController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/laporan', [App\Http\Controllers\Admin\AdminController::class, 'laporan'])->name('laporan');

        // Manajemen Pengumuman
        Route::get('/pengumuman', [App\Http\Controllers\Admin\AdminController::class, 'pengumuman'])->name('pengumuman');
        Route::post('/pengumuman', [App\Http\Controllers\Admin\AdminController::class, 'pengumumanSimpan'])->name('pengumuman.simpan');
        Route::put('/pengumuman/{id}', [App\Http\Controllers\Admin\AdminController::class, 'pengumumanUpdate'])->name('pengumuman.update');
        Route::delete('/pengumuman/{id}', [App\Http\Controllers\Admin\AdminController::class, 'pengumumanHapus'])->name('pengumuman.hapus');
    });
});
