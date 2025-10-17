<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;

// Tampilkan halaman login
Route::get('/', [AuthController::class, 'showLogin'])->name('login.show');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman dashboard
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
