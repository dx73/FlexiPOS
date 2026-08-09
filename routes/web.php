<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['guest'])->group(function() {
    // Route::get('/', [UserController::class, 'index']);

    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/', [SesiController::class, 'login']);
});

Route::get('/home', function() {
    return redirect('/logout');
});

Route::middleware(['auth'])->group(function() {
    Route::get('/pos/index', [UserController::class, 'index']);

    Route::get('/pos/pos', [UserController::class, 'pos']);
    Route::post('/pos/pos/store', [UserController::class, 'posStore']);
    Route::get('/pos/pos/cetak-pdf/{kode}', [UserController::class, 'cetakPdfPos']);

    Route::get('/pos/kategori', [UserController::class, 'kategori']);
    Route::post('/pos/kategori/store', [UserController::class, 'kategoristore']);
    Route::post('/pos/kategori/update', [UserController::class, 'kategoriupdate']);
    Route::post('/pos/kategori/delete', [UserController::class, 'kategoridelete']);

    Route::get('/pos/produk', [UserController::class, 'produk']);
    Route::get('/pos/produk/edit', [UserController::class, 'produkedit']);
    Route::post('/pos/produk/store', [UserController::class, 'produkstore']);
    Route::post('/pos/produk/update', [UserController::class, 'produkupdate']);
    Route::post('/pos/produk/delete', [UserController::class, 'produkdelete']);

    Route::get('/pos/pembelian', [UserController::class, 'pembelian']);
    Route::post('/pos/pembelian/store', [UserController::class, 'pembelianStore']);
    Route::get('/pos/pembelian/detail/{kode_transaksi}', [UserController::class, 'pembelianDetail']);
    Route::post('/pos/pembelian/delete', [UserController::class, 'pembelianDelete']);

    Route::get('/pos/penjualan', [UserController::class, 'penjualan']);
    Route::get('/pos/penjualan/detail/{kode_transaksi}', [UserController::class, 'penjualanDetail']);

    Route::get('/pos/setting', [UserController::class, 'setting']);
    Route::post('/pos/setting', [UserController::class, 'settingstore']);

    Route::get('/pos/report', [UserController::class, 'report']);
    Route::get('/pos/report/download', [UserController::class, 'downloadReport']);
    Route::get('/pos/report/produk', [UserController::class, 'reportProduk']);
    Route::get('/pos/report/pembelian', [UserController::class, 'reportPembelian']);
    Route::get('/pos/report/penjualan', [UserController::class, 'reportPenjualan']);
    Route::get('/pos/report/labarugi', [UserController::class, 'reportLabaRugi']);
    Route::get('/pos/report/point', [UserController::class, 'reportPoint']);

    /*
    Route::get('/pos/admin', [AdminController::class, 'index']);

    Route::get('/pos/kategori', [AdminController::class, 'kategori']);
    Route::post('/pos/kategori/store', [AdminController::class, 'kategoristore']);
    Route::post('/pos/kategori/update', [AdminController::class, 'kategoriupdate']);
    Route::get('/pos/kategori/delete/{id}', [AdminController::class, 'kategoridelete']);

    Route::get('/pos/produk', [AdminController::class, 'produk']);
    Route::post('/pos/produk/store', [AdminController::class, 'produkstore']);
    Route::post('/pos/produk/update', [AdminController::class, 'produkupdate']);
    Route::get('/pos/produk/delete/{id}', [AdminController::class, 'produkdelete']);

    Route::get('/pos/pembelian', [AdminController::class, 'pembelian']);
    Route::post('/pos/pembelian/store', [AdminController::class, 'pembelianstore']);
    Route::post('/pos/pembelian/update', [AdminController::class, 'pembelianupdate']);
    Route::get('/pos/pembelian/delete/{kode}', [AdminController::class, 'pembeliandelete']);

    Route::get('/pos/penjualan', [AdminController::class, 'penjualan']);
    Route::post('/pos/penjualan/store', [AdminController::class, 'penjualanstore']);
    Route::post('/pos/penjualan/update', [AdminController::class, 'penjualanupdate']);
    Route::get('/pos/penjualan/delete/{kode}', [AdminController::class, 'penjualandelete']);
    */

    Route::get('/logout', [SesiController::class, 'logout']);
});
