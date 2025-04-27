<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Page d'accueil et recherche
Route::get('/', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/search', [ProductController::class, 'search'])->name('searchProduct');

// Authentification & profil
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/modifierProfile', [AuthController::class, 'profileEdit'])->name('profile.edit');
Route::get('/profileUpdate', [AuthController::class, 'profileUpdate'])->name('profile.update');

// Commandes utilisateur
Route::get('/orders', [HomeController::class, 'orders'])->name('orders.index');

// CRUD produits
Route::resource('products', ProductController::class);

// PANIER
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');


Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

Route::get('/cart/show', [CartController::class, 'show'])->name('cart.show');

Route::get('/cart/empty', [CartController::class, 'emptyCart'])->name('cart.empty');

Route::get('/cart/items', [CartController::class, 'items'])->name('cart.items');



// CHECKOUT

// Routes pour le checkout
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');



Route::post('/checkout/add', [CheckoutController::class, 'add']);
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/remove', [CheckoutController::class, 'remove'])->name('checkout.remove');
Route::post('/checkout/update', [CheckoutController::class, 'update']);



Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');

Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
Route::get('/payment/id', [CheckoutController::class, 'show'])->name('payment.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
// routes/web.php
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/commande/confirmation/{orderId}', [checkoutController::class, 'confirmationCommande'])->name('order.confirmation');





// Confirmation commande
Route::get('/order-confirmation', function () {
    return view('checkout.confirmation');
})->name('order.confirmation');

// Route temporaire pour vider le panier (à retirer en prod)
Route::get('/clear-cart', function () {
    session()->forget('cart');
    return 'Panier vidé';
});
