<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/search', [ProductController::class, 'search'])->name('searchProduct');
Route::get('/register', [HomeController::class, 'inscription'])->name('register.form');
Route::post('/register/traitement', [HomeController::class, 'traitement_register'])->name('register.process');



Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/modifierProfile', [AuthController::class, 'profileEdit'])->name('profile.edit');
Route::get('/profileUpdate', [AuthController::class, 'profileUpdate'])->name('profile.update');
Route::get('/orders', [HomeController::class, 'orders'])->name('orders.index');


// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);
