<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the Laravel ServiceProvider within a group which
| is assigned the "web" middleware group. Build something great!
|
*/

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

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

// Role-based routing for specific features
Route::middleware(['auth', 'role:admin,pembina'])->group(function () {
    // Anggota: export must be registered before the resource/show route
    Route::get('anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');
    Route::get('anggota', [AnggotaController::class, 'index'])->name('anggota.index');
    Route::resource('anggota', AnggotaController::class)->except(['index', 'create', 'edit']);

    // Kegiatan: export must be registered before the resource/show route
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

// ---------- MATERI ----------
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