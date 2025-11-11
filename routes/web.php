<?php

use App\Http\Controllers\SimpleAuthController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Home page shows login
Route::get('/', [SimpleAuthController::class, 'showLogin'])->name('home');

// Public routes
Route::get('/login', [SimpleAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [SimpleAuthController::class, 'login'])->name('login.post');
Route::get('/resume/public', [ResumeController::class, 'showPublic'])->name('resume.public');

// Protected routes (require simple authentication)
Route::middleware(['simple.auth'])->group(function () {
    Route::get('/dashboard', [ResumeController::class, 'dashboard'])->name('dashboard');
    Route::get('/resume/edit', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::post('/resume/update', [ResumeController::class, 'update'])->name('resume.update');
    Route::post('/logout', [SimpleAuthController::class, 'logout'])->name('logout');
});
