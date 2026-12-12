<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard (Semua role yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Khusus Admin: Kelola Pengguna & Aksi Tulis (Create/Update/Delete) Data Master + Laporan Master
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);

    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->except(['index', 'show']);

    Route::resource('guru', GuruController::class)->except(['index', 'show']);
    Route::resource('mapel', MapelController::class)->except(['index', 'show']);
    Route::resource('siswa', SiswaController::class)->except(['index', 'show']);

    Route::get('/laporan/siswa-kelas', [LaporanController::class, 'siswaPerKelas'])->name('laporan.siswa-kelas');
    Route::get('/laporan/guru-mapel', [LaporanController::class, 'guruDanMapel'])->name('laporan.guru-mapel');
});

// Admin & Guru: Lihat Kelas, Guru, Mapel, serta Input/Ubah/Hapus Nilai & Laporan Nilai per Mapel
Route::middleware(['auth', 'role:admin,guru'])->group(function () {
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->only(['index', 'show']);

    Route::resource('guru', GuruController::class)->only(['index', 'show']);
    Route::resource('mapel', MapelController::class)->only(['index', 'show']);

    Route::resource('nilai', NilaiController::class)->except(['index', 'show']);
    Route::get('/laporan/nilai-mapel', [LaporanController::class, 'nilaiPerMapel'])->name('laporan.nilai-mapel');
});

// Admin & Siswa: Laporan Rekap Nilai per Siswa (Siswa dibatasi hanya nilainya sendiri)
Route::middleware(['auth', 'role:admin,siswa'])->group(function () {
    Route::get('/laporan/nilai-siswa', [LaporanController::class, 'nilaiPerSiswa'])->name('laporan.nilai-siswa');
});

// Semua Role Terautentikasi (dengan otorisasi ketat sesuai role di Controller):
// - Siswa: Admin (CRUD), Guru (Lihat daftar), Siswa (Data diri sendiri)
// - Nilai: Admin (Semua), Guru (Mapel diampu), Siswa (Lihat nilai sendiri)
// - Laporan: Halaman menu laporan sesuai hak akses role
Route::middleware(['auth', 'role:admin,guru,siswa'])->group(function () {
    Route::resource('siswa', SiswaController::class)->only(['index', 'show']);
    Route::resource('nilai', NilaiController::class)->only(['index', 'show']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
