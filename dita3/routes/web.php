<?php

use Illuminate\Support\Facades\Route;

//laravel routing parameters
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
}); 

//Optional Parameters
Route::get('/users/{id}', function ($id = 101) {
        return "User ID: " . $id;
    }); 

//Regular Expression Constraints
Route::get('/admin/{id}', function ($id) {
    return "Admin ID: " . $id;
})->where('id', '[0-9]+');

Route::get('/post/{slug}', function ($slug) {
    return "Post Slug: " . $slug;
})->where('slug', '[A-Za-z0-9-]+');

Route::get('/product/{id}/{name}', function ($id, $name) {
    return "Product ID: " . $id . ", Name: " . $name;
})->where(['id' => '[0-9]+', 'name' => '[A-Za-z]+']);

//Middleware with parameters
Route::get('/age/{id}', function ($id) {
    return "Age: " . $id;
})->middleware('age');