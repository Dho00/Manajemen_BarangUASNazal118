<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController; 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ExportPDFController;


Route::get('/', function () {
    return redirect('/home'); 
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::resource('barangs', BarangController::class);
    Route::resource('transaksis', TransaksiController::class)->middleware('auth');
    Route::get('/export-transaksi-pdf', [ExportPDFController::class, 'export']);

});
