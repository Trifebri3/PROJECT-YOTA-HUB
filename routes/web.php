<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/terms', [App\Http\Controllers\PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [App\Http\Controllers\PageController::class, 'privacy'])->name('privacy');
use App\Http\Controllers\Auth\SocialiteController;

Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\PublicationController;

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard Utama (Layer 1 - Basic/Verified)
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Workspace Super Admin (manage users)
    Route::middleware(['role:super_admin'])->prefix('admin/master')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->name('admin.super.index');
    });

    // Workspace Admin Program (manage programs)
    Route::middleware(['permission:manage programs'])->prefix('admin/programs')->group(function () {
        Route::get('/', [ProgramController::class, 'index'])->name('admin.programs.index');
    });

    // Workspace Admin Publikasi (publish articles)
    Route::middleware(['permission:publish articles'])->prefix('admin/publications')->group(function () {
        Route::get('/', [PublicationController::class, 'index'])->name('admin.publications.index');
    });
});






///member basic
use App\Http\Controllers\MemberBasic\SeminarController;

Route::middleware(['auth', 'verified'])->group(function () {

    // Group khusus fitur Layer 1 (Member Basic)
    Route::prefix('learning')->group(function () {
        Route::get('/seminars', [SeminarController::class, 'index'])->name('member.seminars.index');
        Route::get('/seminars/{slug}', [SeminarController::class, 'show'])->name('member.seminars.show');
    });
// Masukkan ke dalam group learning yang sudah ada
Route::prefix('learning')->group(function () {
    Route::get('/seminars', [SeminarController::class, 'index'])->name('member.seminars.index');
    Route::get('/seminars/{slug}', [SeminarController::class, 'show'])->name('member.seminars.show');

    // Route Baru untuk Register
    Route::post('/seminars/{id}/register', [SeminarController::class, 'register'])->name('member.seminars.register');
    Route::post('/seminars/{id}/claim', [SeminarController::class, 'claimPoint'])->name('member.seminars.claim');
});
});
require __DIR__.'/auth.php';
