<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UtangController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\LaporanController;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Member
    Route::get('/riwayat', [ModuleController::class, 'index'])->defaults('modul', 'riwayat')->name('riwayat.index');

    // Owner saja
    Route::middleware('can:owner')->group(function () {
        Route::get('/laporan', [ModuleController::class, 'index'])->defaults('modul', 'laporan')->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

        Route::prefix('stok')->name('stok.')->group(function () {
            Route::get('/', [BarangController::class, 'index'])->name('index');
            Route::get('/tambah', [BarangController::class, 'create'])->name('create');
            Route::post('/', [BarangController::class, 'store'])->name('store');
            Route::get('/{stok}/ubah', [BarangController::class, 'edit'])->name('edit');
            Route::put('/{stok}', [BarangController::class, 'update'])->name('update');
            Route::post('/{stok}/sesuaikan', [BarangController::class, 'sesuaikan'])->name('sesuaikan');
            Route::post('/{stok}/aktif', [BarangController::class, 'toggle'])->name('toggle');
            Route::delete('/{stok}', [BarangController::class, 'destroy'])->name('destroy');
        });

        Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('penjualan/{penjualan}/batal', [PenjualanController::class, 'batal'])->name('penjualan.batal');
        Route::post('penjualan/{penjualan}/retur', [PenjualanController::class, 'retur'])->name('penjualan.retur');

        Route::resource('pembelian', PembelianController::class)->only(['index', 'create', 'store', 'show']);
        Route::post('pembelian/{pembelian}/batal', [PembelianController::class, 'batal'])->name('pembelian.batal');

        Route::resource('rab', BudgetController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
        Route::post('rab/{rab}/finalkan', [BudgetController::class, 'finalkan'])->name('rab.finalkan');
        Route::post('rab/{rab}/batal', [BudgetController::class, 'batal'])->name('rab.batal');
        Route::delete('rab/{rab}', [BudgetController::class, 'destroy'])->name('rab.destroy');

        Route::get('/utang', [UtangController::class, 'index'])->name('utang.index');
        Route::get('/utang/{utang}', [UtangController::class, 'show'])->name('utang.show');
        Route::post('/utang/{utang}/bayar', [UtangController::class, 'bayar'])->name('utang.bayar');

        Route::resource('supplier', SupplierController::class);
        Route::post('supplier/{supplier}/aktif', [SupplierController::class, 'toggle'])->name('supplier.toggle');

        Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
            Route::get('/', [PelangganController::class, 'index'])->name('index');
            Route::get('/tambah', [PelangganController::class, 'create'])->name('create');
            Route::post('/', [PelangganController::class, 'store'])->name('store');
            Route::get('/{pelanggan}/ubah', [PelangganController::class, 'edit'])->name('edit');
            Route::put('/{pelanggan}', [PelangganController::class, 'update'])->name('update');
            Route::get('/{pelanggan}/angkat', [PelangganController::class, 'angkat'])->name('angkat');
            Route::post('/{pelanggan}/angkat', [PelangganController::class, 'angkatSimpan'])->name('angkat.simpan');
            Route::post('/{pelanggan}/aktif', [PelangganController::class, 'toggle'])->name('toggle');
            Route::delete('/{pelanggan}', [PelangganController::class, 'destroy'])->name('destroy');
        });

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
});
