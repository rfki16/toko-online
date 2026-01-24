<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('produks.index');
});

Route::resource('kategoris', KategoriController::class);
Route::resource('produks', ProdukController::class);

// routes transaksi
Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksis.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksis.store');
Route::get('/transaksi/riwayat', [TransaksiController::class, 'index'])->name('transaksis.index');

// API untuk get harga produk (optional untuk enhancement)
Route::get('/api/produk/{id}/harga', [TransaksiController::class, 'getHargaProduk']);
