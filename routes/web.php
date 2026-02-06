<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kita register semua route web untuk aplikasi.
|
*/

// Halaman default Laravel
Route::get('/', function () {
    return view('welcome');
});

// CRUD transaksi, kecuali 'show' kalau belum dibuat
Route::resource('transactions', TransactionController::class)->except(['show']);

// Route khusus untuk integrasi API FastPrint
Route::get('transactions/fetch-api', [TransactionController::class, 'fetchFromApi'])->name('transactions.fetch-api');

