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

    Route::get('/products', [HomeController::class, 'productIndex'])->name('productList');
    Route::get('/users', [HomeController::class, 'userIndex'])->name('userList');
    Route::get('/roles', [HomeController::class, 'rolesIndex'])->name('rolesList');
    Route::get('/permissions', [HomeController::class, 'permissionsIndex'])->name('permissionsList');
});
