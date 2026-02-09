<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DiscountController;

// Public routes - Customer facing
Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/products', [CustomerController::class, 'index'])->name('products.index');
Route::get('/search', [CustomerController::class, 'search'])->name('products.search');

// Cart routes
Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{product}', [CustomerController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart', [CustomerController::class, 'showCart'])->name('cart.show');

// Checkout routes (require login)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CustomerController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/my-orders', [OrderController::class, 'userOrders'])->name('user.orders');
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
});

// User authentication routes (for customers)
Route::get('/login', [UserController::class, 'showLogin'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('user.login.submit');
Route::get('/register', [UserController::class, 'showRegister'])->name('register');
Route::post('/register', [UserController::class, 'register'])->name('user.register.submit');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Static pages
Route::get('/aanbiedingen', [PageController::class, 'aanbiedingen'])->name('aanbiedingen');
Route::get('/recepten', [PageController::class, 'recepten'])->name('recepten');
Route::get('/recepten/{slug}', [PageController::class, 'receptDetail'])->name('recept.show');
Route::get('/service', [PageController::class, 'service'])->name('service');

// Employee authentication routes
Route::prefix('employee')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('employee.login');
    Route::post('/login', [AuthController::class, 'login'])->name('employee.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('employee.logout');
});

// Protected employee routes
Route::prefix('employee')->middleware('employee')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('employee.dashboard');
    
    // Products management
    Route::resource('products', ProductController::class)->names([
        'index' => 'employee.products.index',
        'create' => 'employee.products.create',
        'store' => 'employee.products.store',
        'show' => 'employee.products.show',
        'edit' => 'employee.products.edit',
        'update' => 'employee.products.update',
        'destroy' => 'employee.products.destroy',
    ]);
    
    // Categories management
    Route::resource('categories', CategoryController::class)->names([
        'index' => 'employee.categories.index',
        'create' => 'employee.categories.create',
        'store' => 'employee.categories.store',
        'show' => 'employee.categories.show',
        'edit' => 'employee.categories.edit',
        'update' => 'employee.categories.update',
        'destroy' => 'employee.categories.destroy',
    ]);
    
    // Orders management
    Route::get('/orders', [OrderController::class, 'index'])->name('employee.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('employee.orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'toggleStatus'])->name('employee.orders.toggle-status');
    
    // Discounts management
    Route::resource('discounts', DiscountController::class)->names([
        'index' => 'employee.discounts.index',
        'create' => 'employee.discounts.create',
        'store' => 'employee.discounts.store',
        'show' => 'employee.discounts.show',
        'edit' => 'employee.discounts.edit',
        'update' => 'employee.discounts.update',
        'destroy' => 'employee.discounts.destroy',
    ]);
});
