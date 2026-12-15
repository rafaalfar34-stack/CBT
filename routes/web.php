<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});

// Dashboard - halaman utama
Route::middleware(['auth', 'role:admin,pembina,anggota'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/tables', function () {
        return view('dashboard.tables');
    })->name('dashboard.tables');
});

// Fitur khusus Admin saja
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Anggota: Import & Export Excel (Admin)
    Route::get('anggota/export-excel', [AnggotaController::class, 'exportExcel'])->name('anggota.export.excel');
    Route::get('anggota/download-template', [AnggotaController::class, 'downloadTemplate'])->name('anggota.download.template');
    Route::post('anggota/import', [AnggotaController::class, 'import'])->name('anggota.import');

    // Absensi: Export Excel (Admin)
    Route::get('absensi/export-excel', [AbsensiController::class, 'exportExcel'])->name('absensi.export.excel');

    // Materi CRUD (Admin)
    Route::get('/materi/create', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{materi}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])->name('materi.destroy');

    // Verifikasi Laporan Member (Admin)
    Route::post('laporan/{id}/verify', [LaporanController::class, 'verify'])->name('laporan.verify');
});

// Role-based routing for Admin & Pembina
Route::middleware(['auth', 'role:admin,pembina'])->group(function () {
    // Anggota
    Route::get('anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');
    Route::get('anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::resource('anggota', AnggotaController::class)->except(['index', 'create', 'edit']);

    // Kegiatan
    Route::get('kegiatan/export/{id}', [KegiatanController::class, 'export'])->name('kegiatan.export');
    Route::resource('kegiatan', KegiatanController::class);

    // Absensi
    Route::get('absensi/export', [AbsensiController::class, 'export'])->name('absensi.export');
    Route::resource('absensi', AbsensiController::class);
});

// ---------- LAPORAN ----------
Route::middleware(['auth'])->group(function () {
    Route::resource('laporan', LaporanController::class)->except(['index']);
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// ---------- PROFIL ----------
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ---------- MATERI (View Only for All) ----------
Route::middleware(['auth'])->group(function () {
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
});

// ---------- GALERI ----------
Route::middleware(['auth'])->group(function () {
    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
});
