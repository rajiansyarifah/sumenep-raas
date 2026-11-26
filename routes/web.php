
<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// MODELS
// ==========================================

use App\Models\JadwalKapal;
use App\Models\Armada;
use App\Models\Informasi;
use App\Models\Pengumuman;


// ==========================================
// CONTROLLERS
// ==========================================

use App\Http\Controllers\AdminController;
use App\Http\Controllers\JadwalKapalController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PesanMasukController;


// ==========================================
// ROUTE PUBLIK
// ==========================================

// BERANDA
Route::get('/', function () {
    return view('beranda');
})->name('beranda');


// JADWAL KAPAL
Route::get('/jadwal', function () {
    $jadwals = JadwalKapal::latest()->get();

    return view('jadwal', compact('jadwals'));
})->name('jadwal');


// ARMADA
Route::get('/armada', function () {
    $armadas = Armada::latest()->get();

    return view('armada', compact('armadas'));
})->name('armada');


// INFORMASI
Route::get('/informasi', function () {
    $informasis = Informasi::latest()->get();

    return view('informasi', compact('informasis'));
})->name('informasi');


// PENGUMUMAN
Route::get('/pengumuman', function () {
    $pengumumans = Pengumuman::latest()->get();

    return view('pengumuman', compact('pengumumans'));
})->name('pengumuman');


// KONTAK
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');


// FORM PESAN MASUK PUBLIK
Route::post('/pesan-masuk', [PesanMasukController::class, 'store'])
    ->name('pesan-masuk.store');



// ==========================================
// ROUTE LOGIN ADMIN
// ==========================================

Route::middleware('guest:admin')->group(function () {

    Route::get('/admin/login', [AdminController::class, 'login'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminController::class, 'prosesLogin'])
        ->name('admin.prosesLogin');

});



// ==========================================
// ROUTE ADMIN (WAJIB LOGIN)
// ==========================================

Route::middleware('auth:admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');


        // JADWAL KAPAL
        Route::resource('/jadwal-kapal', JadwalKapalController::class);


        // ARMADA
        Route::resource('/armada', ArmadaController::class);


        // INFORMASI
        Route::resource('/informasi', InformasiController::class);


        // PENGUMUMAN
        Route::resource('/pengumuman', PengumumanController::class);


        // PESAN MASUK ADMIN
        Route::get('/pesan-masuk', [PesanMasukController::class, 'index'])
            ->name('pesan-masuk.index');

        Route::delete('/pesan-masuk/{id}', [PesanMasukController::class, 'destroy'])
            ->name('pesan-masuk.destroy');


        // LOGOUT
        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('logout');

    });
