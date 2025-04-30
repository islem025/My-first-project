<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

// Page d'accueil et recherche
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/search', [ProductController::class, 'search'])->name('searchProduct');

// Inscription et connexion
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil utilisateur
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
Route::put('/profileUpdate', [ProfileController::class, 'update'])->name('profileUpdate');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');



// Commandes
Route::get('/orders', [HomeController::class, 'orders'])->name('orders.index');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

// Panier
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::get('/cart/show', [CartController::class, 'show'])->name('cart.show');

// Paiement
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::get('/checkout/items', [CheckoutController::class, 'show'])->name('checkout.show');
Route::get('/checkout/payment', [CheckoutController::class, 'showCardPaymentForm'])->name('payment.show');
Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
Route::post('/checkout/store', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');

// CRUD produits
Route::resource('products', ProductController::class);
