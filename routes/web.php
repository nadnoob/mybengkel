<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\SukuCadangController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\DetailServisController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data Resources
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('mekanik', MekanikController::class);
    
    // Suku Cadang with Custom Stock Inflow route
    Route::get('suku-cadang/{suku_cadang}/tambah-stok', [SukuCadangController::class, 'tambahStokForm'])->name('suku-cadang.tambah-stok.form');
    Route::post('suku-cadang/{suku_cadang}/tambah-stok', [SukuCadangController::class, 'tambahStok'])->name('suku-cadang.tambah-stok');
    Route::resource('suku-cadang', SukuCadangController::class);

    // Servis Resource
    Route::resource('servis', ServisController::class);

    // Detail Servis Resource (used for updating items in service bill)
    Route::resource('detail-servis', DetailServisController::class)->only(['store', 'update', 'destroy']);

    // Laporan Routes
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('pelanggan', [LaporanController::class, 'pelanggan'])->name('pelanggan');
        Route::get('kendaraan', [LaporanController::class, 'kendaraan'])->name('kendaraan');
        Route::get('servis', [LaporanController::class, 'servis'])->name('servis');
        Route::get('sparepart', [LaporanController::class, 'sparepart'])->name('sparepart');
    });

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
