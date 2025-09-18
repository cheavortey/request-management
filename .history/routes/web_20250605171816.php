<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController; // Add this

// Public routes (accessible without login)
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login'); // Root to login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [AdminController::class, 'index'])->name('home'); // Dashboard
    Route::get('/dashboard', [AdminController::class, 'home']); // Optional: rename if needed
});
