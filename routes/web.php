<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
 
Route::get('/',[HomeController::class, 'welcome'])->name('welcome');
Route::get('/search',[ProductController::class, 'search'])->name('searchProduct');
Route::get('/login',[HomeController::class, 'login'])->name('login');
Route::get('/inscription',[HomeController::class, 'inscription'])->name('inscription');
Route::get('/profile',[HomeController::class, 'profile'])->name('profile');





// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);
