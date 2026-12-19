<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

// Public Landing Page & Customer Actions
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/feedback', [HomeController::class, 'storeFeedback'])->name('feedback.store');
Route::post('/order-online', [HomeController::class, 'storeOnlineOrder'])->name('order.online');

// Authentication (Admin & Kasir)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/menus', [AdminController::class, 'menus'])->name('menus');
    Route::post('/menus', [AdminController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menus/{menu}', [AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menus/{menu}', [AdminController::class, 'destroyMenu'])->name('menus.destroy');

    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');

    Route::get('/feedbacks', [AdminController::class, 'feedbacks'])->name('feedbacks');
    Route::patch('/feedbacks/{feedback}/toggle', [AdminController::class, 'togglePublishFeedback'])->name('feedbacks.toggle');
    Route::delete('/feedbacks/{feedback}', [AdminController::class, 'destroyFeedback'])->name('feedbacks.destroy');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

// Kasir (POS) Routes
Route::middleware(['auth', 'role:kasir,admin'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pos', [KasirController::class, 'pos'])->name('pos');
    Route::post('/orders', [KasirController::class, 'storeOrder'])->name('orders.store');
    Route::patch('/orders/{order}/status', [KasirController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/{order}/receipt', [KasirController::class, 'receipt'])->name('receipt');
});
