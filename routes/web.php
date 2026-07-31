<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BsdManagementController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserManagementController;

/*
|--------------------------------------------------------------------------
| Auth routes
|--------------------------------------------------------------------------
*/

// Show the login form (GET) - not logged in users only
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

// Handle the login submission (POST)
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit')
    ->middleware('guest');

Route::get('/register', [LoginController::class, 'showRegisterForm'])
    ->name('register')
    ->middleware('guest');

Route::post('/register', [LoginController::class, 'register'])
    ->name('register.submit')
    ->middleware('guest');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/logout', [LoginController::class, 'logout'])
    ->name('logout.get')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Protected routes (only logged-in users can access)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/download', [DashboardController::class, 'download'])->name('dashboard.download');

    Route::get('/user-management', [UserManagementController::class, 'index'])->name('user-management');
    Route::post('/user-management', [UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/user-management/{user}/status', [UserManagementController::class, 'updateStatus'])->name('users.status');

    Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    Route::post('/complaints/upload', [ComplaintController::class, 'upload'])->name('complaints.upload');
    Route::get('/complaints/download', [ComplaintController::class, 'download'])->name('complaints.download');
    Route::patch('/complaints/{complaint}/status', [ComplaintController::class, 'updateStatus'])->name('complaints.status');
    Route::patch('/complaints/{complaint}/reason', [ComplaintController::class, 'updateReason'])->name('complaints.reason');

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/download', [ReviewController::class, 'download'])->name('reviews.download');
    Route::get('/low-ratings', [ReviewController::class, 'lowRatings'])->name('low-ratings');
    Route::patch('/low-ratings/{lowRating}', [ReviewController::class, 'updateLowRating'])->name('low-ratings.update');
    Route::get('/low-ratings/download', [ReviewController::class, 'lowRatingsDownload'])->name('low-ratings.download');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/compare', [ReportController::class, 'compare'])->name('reports.compare');
    Route::get('/reports/download', [ReportController::class, 'download'])->name('reports.download');

    Route::get('/bsd-management', [BsdManagementController::class, 'index'])->name('bsd-management.index');
    Route::post('/bsd-management/upload', [BsdManagementController::class, 'upload'])->name('bsd-management.upload');
    Route::patch('/bsd-management/{bsdManagementRecord}', [BsdManagementController::class, 'update'])->name('bsd-management.update');
    Route::get('/bsd-management/download', [BsdManagementController::class, 'download'])->name('bsd-management.download');
    Route::get('/bsd-management/sample', [BsdManagementController::class, 'sample'])->name('bsd-management.sample');

    Route::get('/bsd-data', [BsdManagementController::class, 'data'])->name('bsd-data.index');
    Route::get('/bsd-data/download', [BsdManagementController::class, 'dataDownload'])->name('bsd-data.download');
    Route::post('/bsd-data/mobile-number', [BsdManagementController::class, 'updateMobileNumber'])->name('bsd-data.mobile-number');

});

require __DIR__.'/leads.report.php/cc calls report.php';
require __DIR__.'/leads.report.php/leads.report.php';
