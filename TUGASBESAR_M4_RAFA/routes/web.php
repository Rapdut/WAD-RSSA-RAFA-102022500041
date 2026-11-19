<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BankAccountController;

// Route utama (publik)
Route::get('/', function () {
    return view('welcome');
});

// Route Modul C: Bank & Rekening (Akses langsung tanpa login)
Route::resource('bank', BankAccountController::class);