<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('permission:product-module')->group(function () {
        Route::get('/products', [HomeController::class, 'productIndex'])->name('productList');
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
});
