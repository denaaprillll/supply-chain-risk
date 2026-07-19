<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\PublicDashboardController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', [LandingController::class, 'index']);

// Dashboard Public (no auth required)
Route::get('/public', [PublicDashboardController::class, 'index'])->name('public.dashboard');

// Login
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');

// Register (UI only — tampilan saja, belum ada proses backend)
Route::get('/register', [RegisterController::class,'index'])
    ->name('register');

Route::post('/register', [RegisterController::class,'store']);

// Dashboard User
Route::get('/dashboard', [App\Http\Controllers\UserDashboardController::class, 'index'])
    ->middleware(['auth', 'user'])
    ->name('dashboard.user');

Route::get('/admin',[AdminDashboardController::class,'index'])
    ->middleware(['auth','admin']);