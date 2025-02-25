<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
 
Route::get('/',[HomeController::class, 'welcome'])->name('welcome');
// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);
