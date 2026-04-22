<?php

use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\BusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('stock-transactions', StockTransactionController::class);
Route::resource('parts', PartController::class);
Route::resource('buses', BusController::class);
