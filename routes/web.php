<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RepairController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [RepairController::class, 'index'])->name('dashboard');
    
    Route::prefix('repairs')->name('repairs.')->group(function () {
        Route::get('/', [RepairController::class, 'index'])->name('index');
        Route::get('/create', [RepairController::class, 'create'])->name('create');
        Route::post('/', [RepairController::class, 'store'])->name('store');
        Route::put('/{repair}/items', [RepairController::class, 'updateItemsReceived'])->name('update-items');
        Route::get('/{repair}', [RepairController::class, 'show'])->name('show');
    });
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [RepairController::class, 'adminIndex'])->name('dashboard');
    
    Route::prefix('repairs')->name('repairs.')->group(function () {
        Route::get('/', [RepairController::class, 'adminIndex'])->name('index');
        Route::post('/{repair}/accept', [RepairController::class, 'accept'])->name('accept');
        Route::post('/{repair}/decline', [RepairController::class, 'decline'])->name('decline');
        Route::post('/{repair}/done', [RepairController::class, 'done'])->name('done');
        Route::get('/{repair}', [RepairController::class, 'adminShow'])->name('show');
        Route::put('/{repair}', [RepairController::class, 'adminUpdate'])->name('update');
    });
});
