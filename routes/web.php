<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

// ── Guest only ──────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ── Authenticated only ──────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/',          fn() => redirect('/dashboard'));
    Route::get('/dashboard', [MovieController::class, 'dashboard'])->name('dashboard');

    // Movies
    Route::get('/movies',         [MovieController::class, 'index'])->name('movies.index');
    Route::post('/movies',        [MovieController::class, 'store'])->name('movies.store');
    Route::put('/movies/{id}',    [MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');

    // Users (admin only)
    Route::get('/users',         [UserController::class, 'index'])->name('users.index');
    Route::post('/users',        [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}',    [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Profile
    Route::get('/profile',                 [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',                 [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password',        [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar',         [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});