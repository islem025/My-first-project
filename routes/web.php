<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
 
Route::get('/',[HomeController::class, 'welcome'])->name('welcome');
Route::get('/search',[ProductController::class, 'search'])->name('searchProduct');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');


// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);
