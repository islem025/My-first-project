<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;




Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');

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
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');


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

Route::post('/checkout/store', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store'); // Traite le paiement

Route::get('/checkout/paypal', function () {
    return view('checkout-paypal'); // Cette vue contiendra ton formulaire PayPal
})->name('checkout.paypal');



use App\Http\Controllers\ProfileController;

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::put('/profile/update', [ProfileController::class, 'update'])->name('profileUpdate');


Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');

// Soumission du formulaire de commande (choix du paiement)
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Formulaire de paiement par carte (simulé avec PayPal)
Route::get('/checkout/paypal', [CheckoutController::class, 'showCardPaymentForm'])->name('checkout.paypal');

// Traitement du paiement après le formulaire carte/PayPal
Route::post('/checkout/pay', [CheckoutController::class, 'processCardPayment'])->name('checkout.process');

// Page de confirmation après commande
Route::get('/commande/{orderId}/confirmation', [CheckoutController::class, 'confirmationCommande'])->name('orders.show');






Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

