<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// CONTROLLERS
// ==========================================

use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PelabuhanController;
use App\Http\Controllers\LintasanController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\JadwalKapalController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PesanMasukController;


// ==========================================
// ROUTE PUBLIK
// ==========================================

// BERANDA
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');

// WILAYAH KEPULAUAN
Route::get('/wilayah', [PublicController::class, 'wilayah'])->name('wilayah');
Route::get('/wilayah/{slug}', [PublicController::class, 'detailWilayah'])->name('wilayah.show');

// INFORMASI PELABUHAN
Route::get('/pelabuhan', [PublicController::class, 'pelabuhan'])->name('pelabuhan');

// INFORMASI LINTASAN / RUTE
Route::get('/lintasan', [PublicController::class, 'lintasan'])->name('lintasan');

// JADWAL KAPAL
Route::get('/jadwal', [PublicController::class, 'jadwal'])->name('jadwal');

// ARMADA KAPAL
Route::get('/armada', [PublicController::class, 'armada'])->name('armada');

// INFORMASI PANDUAN & FASILITAS
Route::get('/informasi', [PublicController::class, 'informasi'])->name('informasi');

// PENGUMUMAN MARITIM & BMKG
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('pengumuman');

// KONTAK RESMI INSTANSI
Route::get('/kontak', [PublicController::class, 'kontak'])->name('kontak');

// FORM PESAN MASUK / KOMENTAR DARI PUBLIK
Route::post('/pesan-masuk', [PesanMasukController::class, 'store'])
    ->name('pesan-masuk.store');
Route::post('/pesan-masuk/{id}/balas', [PesanMasukController::class, 'replyPublic'])
    ->name('pesan-masuk.reply-public');
Route::put('/pesan-masuk/{id}', [PesanMasukController::class, 'updatePublic'])
    ->name('pesan-masuk.update');
Route::delete('/pesan-masuk/{id}', [PesanMasukController::class, 'destroyPublic'])
    ->name('pesan-masuk.destroy');



// ==========================================
// ROUTE LOGIN ADMIN
// ==========================================

Route::middleware('guest:admin')->group(function () {

    Route::get('/admin/login', [AdminController::class, 'login'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminController::class, 'prosesLogin'])
        ->name('admin.prosesLogin');

    // LUPA SANDI: KIRIM KODE VERIFIKASI KE EMAIL
    Route::post('/admin/forgot-password', [AdminController::class, 'kirimKodeReset'])
        ->name('admin.forgot.send');

    // LUPA SANDI: VERIFIKASI KODE & SIMPAN SANDI BARU
    Route::post('/admin/forgot-password/verify', [AdminController::class, 'verifikasiReset'])
        ->name('admin.forgot.verify');

});



// ==========================================
// ROUTE ADMIN (WAJIB LOGIN)
// ==========================================

Route::middleware(['auth:admin', 'nocache'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD DENGAN GRAFIK TABLER
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // MANAJEMEN WILAYAH KEPULAUAN
        Route::resource('/wilayah', WilayahController::class);

        // MANAJEMEN PELABUHAN
        Route::resource('/pelabuhan', PelabuhanController::class);

        // MANAJEMEN LINTASAN / RUTE
        Route::resource('/lintasan', LintasanController::class);

        // MANAJEMEN ARMADA
        Route::resource('/armada', ArmadaController::class);

        // MANAJEMEN JADWAL KAPAL
        Route::resource('/jadwal-kapal', JadwalKapalController::class);

        // MANAJEMEN STATUS OPERASIONAL
        Route::get('/status-operasional', [AdminController::class, 'statusOperasional'])
            ->name('status-operasional.index');

        Route::post('/status-operasional/update-armada/{id}', [AdminController::class, 'updateStatusArmada'])
            ->name('status-operasional.updateArmada');

        Route::post('/status-operasional/update-jadwal/{id}', [AdminController::class, 'updateStatusJadwal'])
            ->name('status-operasional.updateJadwal');

        // MANAJEMEN PENGGUNA ADMIN
        Route::resource('/users', AdminUserController::class);

        // INFORMASI
        Route::resource('/informasi', InformasiController::class);

        // PENGUMUMAN
        Route::resource('/pengumuman', PengumumanController::class);

        // PESAN MASUK
        Route::get('/pesan-masuk', [PesanMasukController::class, 'index'])
            ->name('pesan-masuk.index');

        Route::get('/pesan-masuk/{id}', [PesanMasukController::class, 'show'])
            ->name('pesan-masuk.show');

        Route::post('/pesan-masuk/{id}/balas', [PesanMasukController::class, 'reply'])
            ->name('pesan-masuk.reply');

        Route::delete('/pesan-masuk/{id}', [PesanMasukController::class, 'destroy'])
            ->name('pesan-masuk.destroy');

        // UBAH PASSWORD ADMIN
        Route::post('/ubah-password', [AdminController::class, 'ubahPassword'])
            ->name('ubah-password');

        // LOGOUT
        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');

    });
