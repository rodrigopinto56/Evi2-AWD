<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes — no auth required
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicTrackingController::class, 'index'])->name('home');
Route::post('/track', [PublicTrackingController::class, 'track'])->name('track');

// Auth
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Orders
    Route::get('/orders',                      [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/archived',             [OrderController::class, 'archived'])->name('orders.archived');
    Route::get('/orders/create',               [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders',                     [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}',              [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit',         [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}',              [OrderController::class, 'update'])->name('orders.update');
    Route::patch('/orders/{order}/status',     [OrderController::class, 'changeStatus'])->name('orders.changeStatus');
    Route::post('/orders/{order}/evidence',    [OrderController::class, 'uploadEvidence'])->name('orders.uploadEvidence');
    Route::delete('/orders/{order}',           [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::patch('/orders/{id}/restore',       [OrderController::class, 'restore'])->name('orders.restore');

    // Users (Admin only — enforced inside controller)
    Route::get('/users',              [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',       [UserController::class, 'create'])->name('users.create');
    Route::post('/users',             [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit',  [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}',       [UserController::class, 'update'])->name('users.update');
});
