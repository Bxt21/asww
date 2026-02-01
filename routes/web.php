<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RepairController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('repairs.index');
    })->name('dashboard');
    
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
    Route::get('/dashboard', function () {
        return redirect()->route('admin.repairs.index');
    })->name('dashboard');
    
    // User management routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });
    
    // Repair management routes
    Route::prefix('repairs')->name('repairs.')->group(function () {
        Route::get('/', [RepairController::class, 'adminIndex'])->name('index');
        Route::post('/{repair}/accept', [RepairController::class, 'accept'])->name('accept');
        Route::post('/{repair}/decline', [RepairController::class, 'decline'])->name('decline');
        Route::post('/{repair}/done', [RepairController::class, 'done'])->name('done');
        Route::get('/{repair}', [RepairController::class, 'adminShow'])->name('show');
        Route::put('/{repair}', [RepairController::class, 'adminUpdate'])->name('update');
        Route::get('/{repair}/print', [RepairController::class, 'print'])->name('print');
        Route::get('/history/print', [RepairController::class, 'printHistory'])->name('print-history');
    });
});
