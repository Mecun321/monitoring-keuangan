<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\TargetTabunganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/pemasukan', [TransaksiController::class, 'pemasukan'])->name('pemasukan.index');
    Route::get('/pemasukan/create', [TransaksiController::class, 'createPemasukan'])->name('pemasukan.create');
    Route::post('/pemasukan', [TransaksiController::class, 'storePemasukan'])->name('pemasukan.store');
    Route::get('/pemasukan/{transaksi}/edit', [TransaksiController::class, 'editPemasukan'])->name('pemasukan.edit');
    Route::put('/pemasukan/{transaksi}', [TransaksiController::class, 'updatePemasukan'])->name('pemasukan.update');
    Route::delete('/pemasukan/{transaksi}', [TransaksiController::class, 'destroyPemasukan'])->name('pemasukan.destroy');
    Route::get('/pengeluaran', [TransaksiController::class, 'pengeluaran'])->name('pengeluaran.index');
    Route::get('/pengeluaran/create', [TransaksiController::class, 'createPengeluaran'])->name('pengeluaran.create');
    Route::post('/pengeluaran', [TransaksiController::class, 'storePengeluaran'])->name('pengeluaran.store');
    Route::get('/pengeluaran/{transaksi}/edit', [TransaksiController::class, 'editPengeluaran'])->name('pengeluaran.edit');
    Route::put('/pengeluaran/{transaksi}', [TransaksiController::class, 'updatePengeluaran'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{transaksi}', [TransaksiController::class, 'destroyPengeluaran'])->name('pengeluaran.destroy');
    Route::get('/target-tabungan', [TargetTabunganController::class, 'index'])->name('target-tabungan.index');
    Route::get('/target-tabungan/create', [TargetTabunganController::class, 'create'])->name('target-tabungan.create');
    Route::post('/target-tabungan', [TargetTabunganController::class, 'store'])->name('target-tabungan.store');
    Route::get('/target-tabungan/{target}', [TargetTabunganController::class, 'show'])->name('target-tabungan.show');
    Route::get('/target-tabungan/{target}/tabungan/create',[TargetTabunganController::class, 'createTabungan'])->name('target-tabungan.tabungan.create');
    Route::post('/target-tabungan/{target}/tabungan',[TargetTabunganController::class, 'storeTabungan'])->name('target-tabungan.tabungan.store');
    Route::get('/target-tabungan/{target}/edit', [TargetTabunganController::class, 'edit'])->name('target-tabungan.edit');
    Route::put('/target-tabungan/{target}', [TargetTabunganController::class, 'update'])->name('target-tabungan.update');
    Route::delete('/target-tabungan/{target}', [TargetTabunganController::class, 'destroy'])->name('target-tabungan.destroy');
    Route::get('/tabungan/{detail}/edit', [TargetTabunganController::class, 'editTabungan'])->name('tabungan.edit');
    Route::put('/tabungan/{detail}', [TargetTabunganController::class, 'updateTabungan'])->name('tabungan.update');
    Route::delete('/tabungan/{detail}', [TargetTabunganController::class, 'destroyTabungan'])->name('tabungan.destroy');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

require __DIR__.'/auth.php';
