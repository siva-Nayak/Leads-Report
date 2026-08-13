<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

require __DIR__.'/leads.report.php/leads.report.php';
require __DIR__.'/leads.report.php/cc calls report.php';

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit')
    ->middleware('guest');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/user-management', function () {
        return view('user-management');
    })->name('user-management');
});
