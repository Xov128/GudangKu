<?php

use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
<<<<<<< HEAD
use App\Http\Controllers\LaporanController;
=======
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\StokKeluarController;
use Illuminate\Support\Facades\Route;

// Authentication Routes (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Routes (Protected by Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Stok Barang & Restock WAC
    Route::prefix('barang')->name('barang.')->group(function () {
        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::put('/{barang}', [BarangController::class, 'update'])->name('update');
        Route::delete('/{barang}', [BarangController::class, 'destroy'])->name('destroy');
        Route::post('/{barang}/restock', [BarangController::class, 'restock'])->name('restock');
        Route::get('/logs/history', [BarangController::class, 'logs'])->name('logs');
    });

    // 3. Penjualan & Kasir POS (FEFO)
    Route::prefix('penjualan')->name('penjualan.')->group(function () {
        Route::get('/pos', [PenjualanController::class, 'index'])->name('pos');
        Route::post('/checkout', [PenjualanController::class, 'checkout'])->name('checkout');
        Route::get('/history', [PenjualanController::class, 'history'])->name('history');
        Route::get('/{penjualan}', [PenjualanController::class, 'show'])->name('show');
        Route::post('/{penjualan}/cancel', [PenjualanController::class, 'cancel'])->name('cancel');
        Route::post('/{penjualan}/lunas', [PenjualanController::class, 'lunasKasbon'])->name('lunas');
    });

    // Shortcut ke Kasir POS
    Route::get('/pos', [PenjualanController::class, 'index'])->name('pos');

    // 4. Stok Keluar Lainnya / Kerugian & Pemakaian Pribadi
    Route::prefix('stok-keluar')->name('stok-keluar.')->group(function () {
        Route::get('/', [StokKeluarController::class, 'index'])->name('index');
        Route::post('/', [StokKeluarController::class, 'store'])->name('store');
        Route::delete('/{stokKeluar}', [StokKeluarController::class, 'destroy'])->name('destroy');
    });

<<<<<<< HEAD
    // 5. Laporan Keuangan PDF Otomatis
    Route::get('/laporan/keuangan/pdf', [LaporanController::class, 'keuanganPdf'])->name('laporan.keuangan.pdf');

    // 6. Chat AI Assistant
=======
    // 5. Chat AI Assistant
>>>>>>> 646f7591cf23af873ff49f5e03c4fe6d39058687
    Route::post('/api/ai-chat', [AiAssistantController::class, 'query'])->name('ai.query');
});
