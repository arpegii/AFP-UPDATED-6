<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\TrackController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home / Login
Route::get('/', [AuthController::class, 'show'])->name('auth.form');
Route::get('/login', fn() => redirect()->route('auth.form'));

// Auth
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email Verification
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.resend');
});

// Password change / OTP
Route::middleware('auth')->group(function () {
    Route::post('/change-password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('/verify-password-otp', [PasswordController::class, 'verifyOtp'])->name('password.verify-otp');
});

// Verified users
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Documents CRUD
    Route::get('/documents', [DocumentController::class, 'index'])->name('document.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('document.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('document.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('document.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('document.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('document.destroy');
    Route::get('/documents/{document}/view', [DocumentController::class, 'view'])->name('document.view');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::post('/profile/upload', [ProfileController::class, 'upload'])->name('profile.upload');
    Route::delete('/profile/remove', [ProfileController::class, 'remove'])->name('profile.remove');

    // Module pages
    Route::get('/received', [DocumentController::class, 'received'])->name('received.index');
    Route::get('/outgoing', [DocumentController::class, 'outgoing'])->name('outgoing.index');
    Route::get('/hold', [DocumentController::class, 'hold'])->name('hold.index');
    Route::get('/complete', [DocumentController::class, 'complete'])->name('complete.index');
    Route::get('/track', [TrackController::class, 'index'])->name('track.index');
});
