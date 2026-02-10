<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
  use App\Http\Controllers\InvoiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');

Route::get('/shop/sewa/{pakaian}', [ShopController::class, 'sewa'])
    ->name('shop.sewa');

Route::post('/shop/sewa/{pakaian}', [ShopController::class, 'prosesSewa'])
    ->name('shop.sewa.proses'); // ← WAJIB ADA


    
Route::get('/invoice/{penyewaan}', [InvoiceController::class, 'show'])
    ->name('invoice.show');

Route::get('/riwayat-sewa', [InvoiceController::class, 'index'])
    ->name('invoice.riwayat');

Route::get('/invoice', [InvoiceController::class, 'index'])
    ->name('invoice.index');
