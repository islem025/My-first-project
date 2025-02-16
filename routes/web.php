<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome'); 
});

// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);
