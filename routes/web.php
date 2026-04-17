<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListBarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BukuController;

Route::prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return 'Dashboard Admin';
    });

    Route::get('/users', function () {
        return 'Data Users';
    });

});

Route::get('/', [HomeController::class, 'index']);
Route::get('/contact', [HomeController::class, 'contact']);

Route::get('/listbarang/{kode}/{nama}', [ListBarangController::class, 'show']);

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/login', [LoginController::class, 'index']);
Route::get('/buku', [BukuController::class, 'index']);