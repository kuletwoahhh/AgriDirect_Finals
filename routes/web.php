<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'landing'])->name('landing');

Route::controller(AuthController::class)->group(function (): void {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');

    Route::get('/signup', 'showSignupForm')->name('signup');
    Route::post('/signup', 'register')->name('signup.store');

    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('auth')->controller(ProductController::class)->group(function (): void {
    Route::get('/home', 'home')->name('home');

    Route::get('/products', 'products')->name('products');
    Route::get('/products/{product:slug}', 'showProduct')->name('products.show');
    Route::post('/products/{product}/add-to-cart', 'addToCart')->name('products.addToCart');

    Route::get('/cart', 'cart')->name('cart');
    Route::get('/cart/paid', 'showPaid')->name('cart.paid');
    Route::get('/cart/to-pay', 'showToPay')->name('cart.toPay');
    Route::get('/cart/to-receive', 'showToReceive')->name('cart.toReceive');
    Route::get('/cart/delivered', 'showDelivered')->name('cart.delivered');
    Route::get('/cart/history', 'showCartHistory')->name('cart.history');

    Route::get('/account', 'account')->name('account');
    Route::post('/account/products', 'storeProduct')->name('products.store');
    Route::put('/account/products/{product}', 'updateProduct')->name('products.update');
    Route::delete('/account/products/{product}', 'destroyProduct')->name('products.destroy');
    Route::post('/account/profile', 'updateProfile')->name('profile.update');
    Route::get('/account/payment', 'showPayment')->name('payment');
    Route::get('/account/support', 'showSupport')->name('support');
    Route::post('/account/support', 'createSupportTicket')->name('support.store');
    Route::get('/account/chat', 'showChat')->name('chat');
    Route::post('/account/chat', 'sendChatMessage')->name('chat.send');
    Route::get('/account/help', 'showHelp')->name('help');
    Route::get('/account/help/{topic}', 'showHelpGuide')->name('help.guide');
    Route::get('/account/history', 'showAccountHistory')->name('history');

    Route::post('/cart/{cartItem}/pay', 'processPayment')->name('cart.pay');
    Route::delete('/cart/{cartItem}', 'removeCartItem')->name('cart.remove');
});

