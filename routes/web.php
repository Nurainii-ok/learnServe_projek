<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [SesiController::class, 'index'])->name('login');
    Route::post('/login', [SesiController::class, 'login']);
});

Route::get('/home', function () {
    return redirect('/admin');
    Route::get('/', [HomeController::class, 'index']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->middleware('userAkses:admin');
    Route::get('/provider', [AdminController::class, 'provider'])->middleware('userAkses:provider');
    Route::get('/member', [AdminController::class, 'member'])->middleware('userAkses:member');
    Route::get('/logout', [SesiController::class, 'logout']);
});



Route::get('/', function () {
    return view('welcome'); // atau 'home' jika menggunakan home.blade.php
});

// Route untuk halaman lainnya
Route::get('/elearning', function () {
    return view('elearning');
});

Route::get('/bootcamp', function () {
    return view('bootcamp');
});
