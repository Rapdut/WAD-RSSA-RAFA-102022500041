<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

// Route utama (publik)
Route::get('/', function () {
    return view('welcome');
});

// Route Modul Payment yang diproteksi dengan Middleware Autentikasi
Route::middleware(['auth'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');
});