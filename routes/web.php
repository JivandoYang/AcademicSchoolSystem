<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TryoutController;
use App\Http\Controllers\OrangtuaController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\SisiGuruController;
use App\Http\Controllers\AturKelasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruNilaiController;
use App\Http\Controllers\SisiSiswaController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\GuruPresensiController;
use App\Http\Controllers\JenisKemampuanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MapelSiswaGuruController;

Route::middleware('guest')->group(function () {
    Route::inertia('/login', 'Login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::inertia('/reset', 'Reset')->name('reset');
    Route::post('/reset', [AuthController::class, 'resetPassword']);
});

Route::get('/', [AuthController::class, 'index']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// route admin 
Route::middleware(['auth', 'CheckRole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'laporanAdmin'])->name('laporan');
    Route::get('/cetak', [LaporanController::class, 'cetakLaporanAdmin'])->name('cetak');
    Route::resources(
        [
            'kelas'          => KelasController::class,
            'matapelajaran'  => MapelController::class,
            'tryout'         => TryoutController::class,
            'jeniskemampuan' => JenisKemampuanController::class,
            'prestasi'       => PrestasiController::class,
            'tahunajaran'    => TahunAjaranController::class,
            'orangtua'       => OrangtuaController::class,
            'user'           => UserController::class,
        ],
        [
            'except' => ['show'],
            'parameters' => ['kelas' => 'kelas']
        ]
    );

    //untuk presensi
    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [PresensiController::class, 'index'])->name('index');
        Route::get('/edit/{presensi}', [PresensiController::class, 'edit'])->name('edit'); // ✅ Ubah ini
        Route::get('/{id_kelas}/{id_mapel}', [PresensiController::class, 'detail'])->name('detail');
        Route::get('/create/{id_kelas}/{id_mapel}', [PresensiController::class, 'create'])->name('create');
        Route::post('/store', [PresensiController::class, 'store'])->name('store');
        Route::put('/{presensi}', [PresensiController::class, 'update'])->name('update');
        Route::delete('/{presensi}', [PresensiController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('nilai')->name('nilai.')->group(function () {
        Route::get('/', [NilaiController::class, 'index'])->name('index');
        Route::get('/{id_kelas}/{id_mapel}', [NilaiController::class, 'detail'])->name('detail');
        Route::get('edit/{id_kelas}/{id_mapel}', [NilaiController::class, 'edit'])->name('edit');
        Route::put('update', [NilaiController::class, 'update'])->name('update');
        Route::delete('/{nilai}', [NilaiController::class, 'destroy'])->name('destroy');
    });

    // AturKelas (khusus)
    Route::prefix('aturkelas')->name('aturkelas.')->group(function () {
        Route::get('/', [AturKelasController::class, 'index'])->name('index');
        Route::put('/update', [AturKelasController::class, 'update'])->name('update');
    });

    // Mengajar
    Route::prefix('mengajar')->name('mengajar.')->group(function () {
        Route::get('/', [MapelSiswaGuruController::class, 'index'])->name('index');
        Route::get('/duplikat', [MapelSiswaGuruController::class, 'duplicateMapelToGenap'])->name('duplikat');
        Route::get('/mapelwajib', [MapelSiswaGuruController::class, 'setMapelWajibKelas10'])->name('mapelwajib');
        Route::get('/{mapelsiswaguru}/edit', [MapelSiswaGuruController::class, 'edit'])->name('edit');
        Route::post('/', [MapelSiswaGuruController::class, 'store'])->name('store');
        Route::put('/{mapelsiswaguru}', [MapelSiswaGuruController::class, 'update'])->name('update');
        Route::put('/{mapelsiswaguru}/setGuru', [MapelSiswaGuruController::class, 'setGuruPengajar'])->name('setGuruPengajar');
        Route::delete('/{mapelsiswaguru}', [MapelSiswaGuruController::class, 'destroy'])->name('destroy');
    });

    // GURU (khusus)
    Route::prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');
        Route::get('/create', [GuruController::class, 'create'])->name('create');
        Route::post('/', [GuruController::class, 'store'])->name('store');
        Route::get('/{guru}/edit', [GuruController::class, 'edit'])->name('edit');
        Route::post('/{guru}', [GuruController::class, 'update'])->name('update');
        Route::delete('/{guru}', [GuruController::class, 'destroy'])->name('destroy');
    });

    // siswa (khusus)
    Route::prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::get('/create', [SiswaController::class, 'create'])->name('create');
        Route::post('/', [SiswaController::class, 'store'])->name('store');
        Route::get('/{siswa}/edit', [SiswaController::class, 'edit'])->name('edit');
        Route::post('/{siswa}', [SiswaController::class, 'update'])->name('update');
        Route::delete('/{siswa}', [SiswaController::class, 'destroy'])->name('destroy');
    });
});

//route guru
Route::middleware(['auth', 'CheckRole:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/siswa', [SisiGuruController::class, 'index'])->name('index');
    Route::get('/laporan', [LaporanController::class, 'laporanGuru'])->name('laporan');
    Route::get('/cetak', [LaporanController::class, 'cetakLaporanGuru'])->name('cetak');
    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [GuruPresensiController::class, 'index'])->name('index');
        Route::get('/edit/{presensi}', [GuruPresensiController::class, 'edit'])->name('edit'); // ✅ Ubah ini
        Route::get('/{id_kelas}/{id_mapel}', [GuruPresensiController::class, 'detail'])->name('detail');
        Route::get('/create/{id_kelas}/{id_mapel}', [GuruPresensiController::class, 'create'])->name('create');
        Route::post('/store', [PresensiController::class, 'store'])->name('store');
        Route::put('/{presensi}', [PresensiController::class, 'update'])->name('update');
        Route::delete('/{presensi}', [PresensiController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('nilai')->name('nilai.')->group(function () {
        // Route::get('/', [GuruNilaiController::class, 'index'])->name('index');
        // Route::get('edit', [GuruNilaiController::class, 'edit'])->name('edit');
        // Route::put('update', [NilaiController::class, 'update'])->name('update');
        // Route::delete('/{nilai}', [NilaiController::class, 'destroy'])->name('destroy');

        Route::get('/', [GuruNilaiController::class, 'index'])->name('index');
        Route::get('/{id_kelas}/{id_mapel}', [GuruNilaiController::class, 'detail'])->name('detail');
        Route::get('edit/{id_kelas}/{id_mapel}', [GuruNilaiController::class, 'edit'])->name('edit');
        Route::put('/{nilai}', [NilaiController::class, 'update'])->name('update');
        Route::delete('/{nilai}', [NilaiController::class, 'destroy'])->name('destroy');
    });
});

//route siswa
Route::middleware(['auth', 'CheckRole:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SisiSiswaController::class, 'index'])->name('index');
    Route::get('/cetak', [LaporanController::class, 'cetakLaporanSiswa'])->name('cetak');
    Route::get('nilai', [SisiSiswaController::class, 'nilai'])->name('nilai');
    Route::get('presensi', [SisiSiswaController::class, 'presensi'])->name('presensi');
    Route::get('prestasi', [SisiSiswaController::class, 'prestasi'])->name('prestasi');
    Route::get('tryout', [SisiSiswaController::class, 'tryout'])->name('tryout');
    Route::get('mapel', [SisiSiswaController::class, 'pilihMatapelajaran'])->name('mapel');
    Route::post('storemapel', [SisiSiswaController::class, 'storeMatapelajaran'])->name('storemapel');
});;
