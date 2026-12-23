<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KasirController;


//Autentikasi (Login & Logout)
Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login/proses', [AuthController::class, 'prosesLogin']);
Route::get('/logout', [AuthController::class, 'logout']);

//Master Menu & Stok (Admin)
Route::get('/produk', [ProdukController::class, 'index']);
Route::post('/produk/simpan', [ProdukController::class, 'store']);
Route::post('/produk/update/{id}', [ProdukController::class, 'update']);
Route::get('/produk/hapus/{id}', [ProdukController::class, 'destroy']);

//Transaksi Kasir, Pembayaran, Struk & Laporan Closing
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::post('/kasir/produk/autocomplete', [KasirController::class, 'getDataProduk'])->name('kasir.produk');
Route::post('/kasir/bayar', [KasirController::class, 'store'])->name('kasir.bayar');
Route::get('/laporan', [KasirController::class, 'laporan'])->name('kasir.laporan');
Route::get('/laporan/export-pdf', [KasirController::class, 'exportPdf']);



