<?php

use App\Http\Controllers\Admin\CartController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('home-02', [HomeController::class, 'home02'])->name('home.home02');
Route::get('home-03', [HomeController::class, 'home03'])->name('home.home03');
Route::get('blog', [HomeController::class, 'blog'])->name('home.blog');
Route::get('blog-details', [HomeController::class, 'blogDetails'])->name('home.blogDetails');
Route::get('about', [HomeController::class, 'about'])->name('home.about');
Route::get('products', [HomeController::class, 'products'])->name('home.products');
Route::get('project-details/{slug}', [HomeController::class, 'projectDetails'])->name('home.projectDetails');
Route::get('shoping-cart', [HomeController::class, 'shoppingCart'])->name('home.shoppingCart');
Route::get('contact', [HomeController::class, 'contact'])->name('home.contact');


Route::post('/add-to-cart', [CartController::class, 'store'])->name('cart.store');
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');


Route::middleware(['auth'])->group(function () {
    Route::get('/checkout/address/{productId}', [CheckoutController::class, 'showAddressForm'])->name('checkout.address');
    Route::post('/checkout/address/{productId}', [CheckoutController::class, 'storeAddress'])->name('checkout.storeAddress');
    Route::get('/checkout/payment/{productId}', [CheckoutController::class, 'showPaymentPage'])->name('checkout.payment');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

    Route::post('/razorpay/create-order', [CheckoutController::class, 'createRazorpayOrder'])->name('razorpay.createOrder');
    Route::post('/razorpay/verify', [CheckoutController::class, 'verifyPayment'])->name('razorpay.verify');

    Route::get('/my-orders', [UserOrderController::class, 'myOrders'])->name('orders.myOrders');
  Route::post('/orders/{id}/cancel', [UserOrderController::class, 'cancelOrder'])->name('orders.cancel');
});
