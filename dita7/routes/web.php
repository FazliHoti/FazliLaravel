<?php

use Illuminate\Support\Facades\Route;   
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'home'])->name('blog.home');
Route::get('/contact', [BlogController::class, 'create'])->name('blog.contact');
Route::post('/contact', [BlogController::class, 'store'])->name('blog.store');
Route::get('/about', [BlogController::class, 'about'])->name('blog.about');
