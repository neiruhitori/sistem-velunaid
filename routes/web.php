<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GameController;
use App\Http\Controllers\Admin\GameMasterController;
use App\Http\Controllers\Admin\GameProductController;

// Customer Routes (No Login Required)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'product'])->name('product.detail');
Route::get('/check-transaction', [HomeController::class, 'checkTransaction'])->name('check.transaction');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Google OAuth Routes
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// Order Routes
Route::post('/order/create', [OrderController::class, 'store'])->name('order.store');
Route::post('/order/notification', [OrderController::class, 'notification'])->name('order.notification');
Route::get('/order/finish/{orderCode}', [OrderController::class, 'finish'])->name('order.finish');
Route::get('/order/status/{orderCode}', [OrderController::class, 'checkStatus'])->name('order.status');

// Customer Profile (Protected)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [HomeController::class, 'profile'])->name('profile');
    Route::put('/profile', [HomeController::class, 'updateProfile'])->name('profile.update');
});

// Admin Routes (Protected by Auth Middleware)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('games', GameController::class);
    Route::resource('game-masters', GameMasterController::class);

    // Nested routes for game products
    Route::prefix('games/{game}')->name('game-products.')->group(function () {
        Route::get('/products', [GameProductController::class, 'index'])->name('index');
        Route::get('/products/create', [GameProductController::class, 'create'])->name('create');
        Route::post('/products', [GameProductController::class, 'store'])->name('store');
        Route::get('/products/{product}/edit', [GameProductController::class, 'edit'])->name('edit');
        Route::put('/products/{product}', [GameProductController::class, 'update'])->name('update');
        Route::delete('/products/{product}', [GameProductController::class, 'destroy'])->name('destroy');
    });
});
