<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add')->middleware('auth');
Route::patch('/update-cart', [CartController::class, 'update'])->name('cart.update');
Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');

// Orders
Route::post('/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('checkout')->middleware('auth');

// Admin
Route::middleware(['auth'])->prefix('admin')->group(function() {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/password', [\App\Http\Controllers\AdminController::class, 'showChangePassword'])->name('admin.password');
    Route::post('/password', [\App\Http\Controllers\AdminController::class, 'updatePassword'])->name('admin.password.update');
    
    // Product Management
    Route::resource('products', \App\Http\Controllers\AdminProductController::class, ['as' => 'admin']);
    
    // Category Management
    Route::resource('categories', \App\Http\Controllers\AdminCategoryController::class, ['as' => 'admin']);
});

// Payment
Route::get('/payment/pay/{id}', [\App\Http\Controllers\PaymentController::class, 'pay'])->name('payment.pay')->middleware('auth');
Route::post('/payment/callback', [\App\Http\Controllers\PaymentController::class, 'callback'])->name('payment.callback'); // CSRF Exemption Needed
Route::post('/payment/result', [\App\Http\Controllers\PaymentController::class, 'result'])->name('payment.result'); // CSRF Exemption Needed
