<?php

use App\Http\Controllers\HomeController;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\ProductDetail;
use App\Livewire\ProductList;
use Illuminate\Support\Facades\Route;

Route::get('/', function() {
    return view('home.welcome');
})->name('home');
Route::get('/payment-success', function() {
    return view('home.payment_success');
})->name('payment-success');
Route::get('/product-list', ProductList::class)->name('home-products');
Route::get('/detail/{product}', ProductDetail::class)->name('detail');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('permission:product-module')->group(function () {
        Route::get('/products', [HomeController::class, 'productIndex'])->name('product.list');
        Route::get('/products/edit/{id}', [HomeController::class, 'productEdit'])->name('product.edit');
    });

    Route::middleware('permission:user-module')->group(function () {
        Route::get('/users', [HomeController::class, 'userIndex'])->name('userList');
    });
    Route::middleware('permission:roles-module')->group(function () {
        Route::get('/roles', [HomeController::class, 'rolesIndex'])->name('rolesList');
    });
    Route::middleware('permission:permission-module')->group(function () {
        Route::get('/permissions', [HomeController::class, 'permissionsIndex'])->name('permissionsList');
    });
    Route::get('/cart', Cart::class)->name('cart');
    Route::get('/checkout', Checkout::class)->name('checkout');
    Route::post('/create-order', [HomeController::class, 'createOrder'])->name('processOrder');
});
