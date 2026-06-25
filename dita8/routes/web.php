<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CryptoController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ProductsController;

Route::get('/', [CryptoController::class, 'index'])->name('crypto');
Route::get('/users', [UsersController::class, 'index'])->name('users');
Route::get('/products', [ProductsController::class, 'index'])->name('products');
