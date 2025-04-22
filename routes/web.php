<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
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


Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/show', [CartController::class, 'show'])->name('cart.show');
Route::get('/checkout/items', [CheckoutController::class, 'show'])->name('checkout.show');


// Routes pour le CRUD des produits
Route::resource('products', ProductController::class);


// Afficher le panier
Route::get('/checkout', [CheckoutController::class, 'showCart'])->name('cart.show');

// Ajouter au panier
Route::post('/cart/add', [CheckoutController::class, 'addToCart'])->name('cart.add');

// Vider le panier
Route::post('/cart/clear', [CheckoutController::class, 'clearCart'])->name('cart.clear');

// Finaliser le paiement
Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');

// Page de confirmation après paiement (simple exemple)
Route::get('/order-confirmation', function () {
    return view('checkout.confirmation');
})->name('order.confirmation');


