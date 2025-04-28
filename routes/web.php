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
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');


// Route pour afficher le formulaire de paiement par carte de crédit
Route::get('/checkout/payment', [CheckoutController::class, 'showCardPaymentForm'])->name('payment.show');
Route::post('/checkout/complete', [CheckoutController::class, 'complete'])->name('checkout.complete'); // Traite le paiement
Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store'); // Traite le paiement




<<<<<<< HEAD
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
=======
>>>>>>> 3cff9ba22ee6de3b44f7e34496adaf8a2ec0cb35
