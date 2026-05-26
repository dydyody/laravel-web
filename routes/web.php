<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::prefix('admin')->group(function () {

    Route::get('/dashboard',
        [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/reports/sales',
        [AdminController::class, 'salesReport'])
        ->name('admin.sales');

    Route::get('/orders',
        [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/orders/{id}',
        [AdminOrderController::class, 'show'])
        ->name('admin.orders.show');

    Route::post('/orders/{id}/update',
        [AdminOrderController::class, 'update'])
        ->name('admin.orders.update');

});

Route::resource('products', ProductController::class);

Route::prefix('customer')->group(function () {
    Route::get('/dashboard',
        [CustomerController::class, 'dashboard'])
        ->name('customer.dashboard');

    Route::get('/product',
        [CustomerController::class, 'product'])
        ->name('customer.products');

});

Route::get('/cart',
    [CartController::class, 'index'])
    ->name('customer.cart');

Route::post('/cart/add/{productId}',
    [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/update/{cartId}',
    [CartController::class, 'update'])
    ->name('cart.update');

Route::post('/cart/remove/{cartId}',
    [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/checkout',
    [OrderController::class, 'checkout'])
    ->name('customer.checkout');

Route::post('/checkout/process',
    [OrderController::class, 'checkoutProcess'])
    ->name('checkout.process');

Route::get('/order/confirmation/{orderId}',
    [OrderController::class, 'confirmation'])
    ->name('customer.order.confirmation');

Route::get('/orders',
    [OrderController::class, 'orders'])
    ->name('customer.orders');

Route::get('/orders/{orderId}',
    [OrderController::class, 'show'])
    ->name('customer.orders.show');