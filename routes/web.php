<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\OpenApiController;
use Illuminate\Support\Facades\Route;

// Authentication routes with rate limiting (SECURITY: prevent brute force)
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/user', [LoginController::class, 'user'])->name('user');

// Public read-only routes for cars (with light throttling)
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
    Route::get('/cars/{car}', [CarController::class, 'show'])->name('cars.show');
    Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
    Route::get('/parts/{part}', [PartController::class, 'show'])->name('parts.show');
});

// Protected CRUD routes for cars (only authenticated users)
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::get('/cars/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
    Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
    Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::patch('/cars/{car}', [CarController::class, 'update']);
    Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
});

// Protected CRUD routes for parts (only authenticated users)
Route::middleware(['auth', 'throttle:30,1'])->group(function () {
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
    Route::get('/parts/{part}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{part}', [PartController::class, 'update'])->name('parts.update');
    Route::patch('/parts/{part}', [PartController::class, 'update']);
    Route::delete('/parts/{part}', [PartController::class, 'destroy'])->name('parts.destroy');
});

// Protected API documentation (OpenAPI + Swagger UI)
Route::middleware('auth')->group(function () {
    Route::get('/openapi.json', [OpenApiController::class, 'spec'])->name('openapi.json');
    Route::get('/docs', [OpenApiController::class, 'docs'])->name('docs');
});

// SPA fallback
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');