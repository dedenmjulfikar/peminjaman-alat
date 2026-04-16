<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AlatController as AdminAlatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\LaporanController;
use App\Http\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController as PetugasPengembalianController;
use App\Http\Controllers\Peminjam\AlatController as PeminjamAlatController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;
use App\Http\Controllers\Peminjam\PengembalianController as PeminjamPengembalianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default => redirect()->route('peminjam.dashboard'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('kategoris', KategoriController::class)->except(['show']);
    Route::resource('alats', AdminAlatController::class)->except(['show']);

    Route::post('peminjamans/{peminjaman}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjamans.approve');
    Route::post('peminjamans/{peminjaman}/reject', [AdminPeminjamanController::class, 'reject'])->name('peminjamans.reject');
    Route::resource('peminjamans', AdminPeminjamanController::class);

    Route::resource('pengembalians', AdminPengembalianController::class);

    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/', PetugasDashboardController::class)->name('dashboard');

    Route::post('peminjamans/{peminjaman}/approve', [PetugasPeminjamanController::class, 'approve'])->name('peminjamans.approve');
    Route::post('peminjamans/{peminjaman}/reject', [PetugasPeminjamanController::class, 'reject'])->name('peminjamans.reject');
    Route::resource('peminjamans', PetugasPeminjamanController::class);

    Route::resource('pengembalians', PetugasPengembalianController::class);

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak', [LaporanController::class, 'print'])->name('laporan.print');
});

Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/', PeminjamDashboardController::class)->name('dashboard');

    Route::get('alats', [PeminjamAlatController::class, 'index'])->name('alats.index');
    Route::get('alats/{alat}', [PeminjamAlatController::class, 'show'])->name('alats.show');

    Route::resource('peminjamans', PeminjamPeminjamanController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('pengembalians/create', [PeminjamPengembalianController::class, 'create'])->name('pengembalians.create');
    Route::post('pengembalians', [PeminjamPengembalianController::class, 'store'])->name('pengembalians.store');
});
