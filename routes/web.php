<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SesiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/', [SesiController::class, 'login']);
});

Route::get('/home', function () {
    return redirect('/admin');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->middleware('userAkses:admin');
    Route::get('/provider', [AdminController::class, 'provider'])->middleware('userAkses:provider');
    Route::get('/member', [AdminController::class, 'member'])->middleware('userAkses:member');
    Route::get('/logout', [SesiController::class, 'logout']);
});
