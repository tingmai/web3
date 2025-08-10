<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::view('/', 'welcome')->name('welcome');
Route::view('/home', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

Route::get('/courses', function() {
    $courses = [
        ['title' => 'Laravel for Beginners', 'instructor' => 'Jane Doe', 'price' => 49, 'slug' => 'laravel-for-beginners'],
        ['title' => 'Advanced PHP Patterns', 'instructor' => 'John Smith', 'price' => 59, 'slug' => 'advanced-php-patterns'],
        ['title' => 'Intro to SQL', 'instructor' => 'Alex Chen', 'price' => 39, 'slug' => 'intro-to-sql'],
    ];
    return view('courses.index', compact('courses'));
})->name('courses.index');

Route::get('/courses/{slug}', function(string $slug) {
    return view('courses.show', compact('slug'));
})->name('courses.show');

Route::view('/cart', 'cart')->name('cart.index');
Route::post('/cart/add', function() {
    return back()->with('status', 'Added to cart');
})->name('cart.add');
Route::post('/cart/update', function() {
    return back()->with('status', 'Cart updated');
})->name('cart.update');
Route::post('/cart/remove', function() {
    return back()->with('status', 'Item removed');
})->name('cart.remove');

Route::view('/checkout', 'checkout')->name('checkout.index');
Route::post('/checkout', function() {
    return redirect()->route('home')->with('status', 'Payment successful');
})->name('checkout.process');

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');