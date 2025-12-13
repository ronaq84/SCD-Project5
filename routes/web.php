<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;

// Static pages
Route::view('/', 'home');
Route::view('/about', 'about');
Route::resource('/admin/products', ProductController::class);


// Contact page
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.submit');
Route::get('/products', [ProductController::class, 'frontendProducts'])->name('products.front');


// Product + Cart + Checkout
Route::view('/product-detail-one', 'product-detail-one')->name('product.detail');
Route::view('/cart', 'cart')->name('cart');
Route::view('/checkout', 'checkout')->name('checkout');

// Order confirmation
Route::get('/checkout/confirm', function() {
    return view('checkout.confirm');
})->name('checkout.confirm');

Route::view('/thankyou', 'thankyou')->name('thankyou');


// ✅ Static checkout POST route (no controller)
Route::post('/checkout/place-order', function (Request $request) {
    // Simulate order placement (no DB)
    return redirect()->back()->with('success', 'Order placed successfully!');
})->name('checkout.placeOrder');

// (Optional) if you ever add cart remove feature:
Route::delete('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
