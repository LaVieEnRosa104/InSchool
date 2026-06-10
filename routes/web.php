<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// ==================== RUTE PUBLIK (Tidak Perlu Login) ====================
// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==================== RUTE YANG PERLU LOGIN ====================
Route::middleware('auth')->group(function () {

    // Dashboard berdasarkan Role (RUTE LANGSUNG)
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard')->middleware('role:admin');

    Route::get('/guru/dashboard', function () {
        return view('guru.dashboard');
    })->name('guru.dashboard')->middleware('role:guru');


    // ==================== GROUP KHUSUS ADMIN ====================
    // Semua rute di sini akan memiliki:
    // - Prefix URL: '/admin' (contoh: /admin/siswas)
    // - Prefix Nama: 'admin.' (contoh: route('admin.siswas.index'))
    // - Middleware: 'role:admin' (otomatis untuk semua rute dalam grup)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {

        // Dashboard (alternatif, bisa diakses via /admin/dashboard)
        // Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('dashboard');

        // CRUD Manajemen Pengguna (Guru)
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

        // CRUD Manajemen Siswa
        Route::resource('siswas', \App\Http\Controllers\Admin\SiswaController::class);

        // CRUD Manajemen Nilai (dengan rute nested)
        Route::get('nilais', [\App\Http\Controllers\Admin\NilaiController::class, 'index'])->name('nilais.index');
        Route::get('nilais/{siswa}', [\App\Http\Controllers\Admin\NilaiController::class, 'show'])->name('nilais.show');
        Route::get('nilais/{siswa}/create', [\App\Http\Controllers\Admin\NilaiController::class, 'create'])->name('nilais.create');
        Route::post('nilais/{siswa}', [\App\Http\Controllers\Admin\NilaiController::class, 'store'])->name('nilais.store');
        Route::get('nilais/{siswa}/{nilai}/edit', [\App\Http\Controllers\Admin\NilaiController::class, 'edit'])->name('nilais.edit');
        Route::put('nilais/{siswa}/{nilai}', [\App\Http\Controllers\Admin\NilaiController::class, 'update'])->name('nilais.update');
        Route::delete('nilais/{siswa}/{nilai}', [\App\Http\Controllers\Admin\NilaiController::class, 'destroy'])->name('nilais.destroy');
        Route::get('nilais/{siswa}/{tahunAjaran}/{semester}', [\App\Http\Controllers\Admin\NilaiController::class, 'showSemester'])->name('nilais.semester.show');

        Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\MonitoringController::class, 'index'])
            ->name('index');
        Route::get('/{kuisioner}', [\App\Http\Controllers\Admin\MonitoringController::class, 'show'])
            ->name('show');
        Route::delete('/{kuisioner}', [\App\Http\Controllers\Admin\MonitoringController::class, 'destroy'])
            ->name('destroy');
        });

        Route::prefix('analisis-prediktif')->name('analisis-prediktif.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AnalisisPrediktifController::class, 'index'])
            ->name('index');
        Route::get('/rekomendasi', [\App\Http\Controllers\Admin\AnalisisPrediktifController::class, 'rekomendasi'])
            ->name('rekomendasi');
        Route::get('/{siswa}/analisis', [\App\Http\Controllers\Admin\AnalisisPrediktifController::class, 'analisis'])
            ->name('analisis');
        Route::delete('/rekomendasi/{rekomendasi}', [\App\Http\Controllers\Admin\AnalisisPrediktifController::class, 'destroy'])
            ->name('destroy');
        });
        // Nantinya tambahkan di sini:
        // - Rute Manajemen Nilai
        // - Rute Analisis Prediktif
        // - Rute Laporan, dll.
    });

    // ==================== GROUP KHUSUS GURU ====================
    // Bisa ditambahkan nanti untuk fitur observasi
    // Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
    //     Route::resource('observasi', \App\Http\Controllers\Guru\ObservasiController::class);
    // });
    Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', function () {
        return view('guru.dashboard');
    })->name('dashboard');
        Route::prefix('observasi-minat-bakat')->name('observasi-minat-bakat.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Guru\ObservasiMinatBakatController::class, 'index'])
            ->name('index');
        Route::get('/{siswa}', [\App\Http\Controllers\Guru\ObservasiMinatBakatController::class, 'show'])
            ->name('show');
        Route::post('/{siswa}/analisis', [\App\Http\Controllers\Guru\ObservasiMinatBakatController::class, 'analisis'])
            ->name('analisis');
        });
        Route::prefix('observasi-metode')->name('observasi-metode.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Guru\ObservasiMetodeController::class, 'index'])
            ->name('index');
        Route::post('/', [\App\Http\Controllers\Guru\ObservasiMetodeController::class, 'store'])
            ->name('store');
    });
    });
});