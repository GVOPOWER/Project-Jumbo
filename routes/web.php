<?php

/**
 * web.php - Routebestand voor alle webpagina routes
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\DiscountController;

// ============================================================
// Publieke routes - Klant-zijde
// ============================================================

// Homepagina en productoverzicht
Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/products', [CustomerController::class, 'index'])->name('products.index');

// Winkelwagen routes
Route::post('/cart/add/{product}', [CustomerController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{product}', [CustomerController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CustomerController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart', [CustomerController::class, 'showCart'])->name('cart.show');

// ============================================================
// Beveiligde routes - Ingelogde klanten
// ============================================================

Route::middleware('auth')->group(function ()
{
    // Afrekenen en bestellingen
    Route::get('/checkout', [CustomerController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CustomerController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/my-orders', [OrderController::class, 'userOrders'])->name('user.orders');

    // Gebruikersprofiel
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');
});

// ============================================================
// Authenticatie routes - Klanten
// ============================================================

Route::get('/login', [UserController::class, 'showLogin'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('user.login.submit');
Route::get('/register', [UserController::class, 'showRegister'])->name('register');
Route::post('/register', [UserController::class, 'register'])->name('user.register.submit');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// ============================================================
// Statische paginas
// ============================================================

Route::get('/aanbiedingen', [PageController::class, 'aanbiedingen'])->name('aanbiedingen');
Route::get('/recepten', [PageController::class, 'recepten'])->name('recepten');
Route::get('/recepten/{slug}', [PageController::class, 'receptDetail'])->name('recept.show');
Route::get('/service', [PageController::class, 'service'])->name('service');

// ============================================================
// Medewerker authenticatie routes
// ============================================================

Route::prefix('employee')->group(function ()
{
    Route::get('/login', [AuthController::class, 'showLogin'])->name('employee.login');
    Route::post('/login', [AuthController::class, 'login'])->name('employee.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('employee.logout');
});

// ============================================================
// Beveiligde medewerker routes - Dashboard en beheer
// ============================================================

Route::prefix('employee')->middleware('employee')->group(function ()
{
    // Dashboard
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('employee.dashboard');

    // Productenbeheer (CRUD)
    Route::resource('products', ProductController::class)->names([
        'index' => 'employee.products.index',
        'create' => 'employee.products.create',
        'store' => 'employee.products.store',
        'show' => 'employee.products.show',
        'edit' => 'employee.products.edit',
        'update' => 'employee.products.update',
        'destroy' => 'employee.products.destroy',
    ]);

    // Categoriebeheer (CRUD)
    Route::resource('categories', CategoryController::class)->names([
        'index' => 'employee.categories.index',
        'create' => 'employee.categories.create',
        'store' => 'employee.categories.store',
        'show' => 'employee.categories.show',
        'edit' => 'employee.categories.edit',
        'update' => 'employee.categories.update',
        'destroy' => 'employee.categories.destroy',
    ]);

    // Bestellingenbeheer
    Route::get('/orders', [OrderController::class, 'index'])->name('employee.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('employee.orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'toggleStatus'])->name('employee.orders.toggle-status');

    // Kortingenbeheer (CRUD)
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
