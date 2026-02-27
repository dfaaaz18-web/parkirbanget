<?php

use App\Http\Controllers\AreaParkirController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\LaporanOwnerController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    // Form opsional: buat admin pertama kali jika belum ada
    Route::get('/setup-admin', [AuthController::class, 'createFirstAdmin'])->name('setup-admin');
    Route::post('/setup-admin', [AuthController::class, 'storeFirstAdmin'])->name('setup-admin.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ================================
// Admin only
// ================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);

    Route::resource('tarif', TarifController::class)->except(['show']);

    Route::resource('area', AreaParkirController::class)->except(['show']);

    // Recycle bin / soft delete management (admin only)
    Route::get('area/trash', [AreaParkirController::class, 'trash'])->name('area.trash');
    Route::post('area/{id}/restore', [AreaParkirController::class, 'restore'])->name('area.restore');
    Route::delete('area/{id}/force-delete', [AreaParkirController::class, 'forceDelete'])->name('area.force-delete');

    Route::get('tarif/trash', [TarifController::class, 'trash'])->name('tarif.trash');
    Route::post('tarif/{id}/restore', [TarifController::class, 'restore'])->name('tarif.restore');
    Route::delete('tarif/{id}/force-delete', [TarifController::class, 'forceDelete'])->name('tarif.force-delete');

    Route::get('users/trash', [UserController::class, 'trash'])->name('users.trash');
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [UserController::class, 'forceDelete'])->name('users.force-delete');

    Route::resource('kendaraan', KendaraanController::class)->except(['show']);

    Route::get('kendaraan/trash', [KendaraanController::class, 'trash'])->name('kendaraan.trash');
    Route::post('kendaraan/{id}/restore', [KendaraanController::class, 'restore'])->name('kendaraan.restore');
    Route::delete('kendaraan/{id}/force-delete', [KendaraanController::class, 'forceDelete'])->name('kendaraan.force-delete');
});

// Log Aktivitas: admin (semua) dan petugas (hanya aktivitas sendiri)
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');
});

// ================================
// Petugas
// ================================
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/masuk', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('transaksi/masuk', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::get('transaksi/keluar', [TransaksiController::class, 'formKeluar'])->name('transaksi.keluar.form');
    Route::post('transaksi/keluar', [TransaksiController::class, 'prosesKeluar'])->name('transaksi.keluar.proses');

    Route::get('transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('transaksi/{transaksi}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
});

// ================================
// Owner
// ================================
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('laporan/owner', [LaporanOwnerController::class, 'index'])->name('laporan.owner');
    Route::get('laporan/owner/print', [LaporanOwnerController::class, 'print'])->name('laporan.owner.print');
    Route::get('laporan/owner/export-excel', [LaporanOwnerController::class, 'exportExcel'])->name('laporan.owner.export.excel');
    Route::get('laporan/owner/export-pdf', [LaporanOwnerController::class, 'exportPdf'])->name('laporan.owner.export.pdf');
});
