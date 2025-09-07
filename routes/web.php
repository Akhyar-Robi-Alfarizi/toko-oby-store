<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CirengController;
use App\Http\Controllers\MwaterController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home

Route::get('/', [HomeController::class, 'create'])->name('index');

Route::fallback(function () {
    return response()->view('404', [], 404);
});

Route::get('/account', function () {
    return view('account');
});

Route::get('/category', function () {
    return view('category');
});

Route::get('/login', function () {
    return view('login');
});

// Register

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Login

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/product-details', function () {
    return view('product-details');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/cart', function () {
    return view('cart');
});

Route::get('/support', function () {
    return view('support');
});

Route::get('/checkout', function () {
    return view('checkout');
});

// Admin Bagian Cireng

Route::get('/cireng', [CirengController::class, 'index'])->name('cireng.index');
Route::get('/cireng/create', [CirengController::class, 'create'])->name('cireng.create');
Route::post('/cireng', [CirengController::class, 'store'])->name('cireng.store');
Route::resource('cireng', CirengController::class);

// Admin Bagian Magic Water

Route::get('/mwater', [MwaterController::class, 'index'])->name('mwater.index');
Route::get('/mwater/create', [MwaterController::class, 'create'])->name('mwater.create');
Route::post('/mwater', [MwaterController::class, 'store'])->name('mwater.store');
Route::resource('mwater', MwaterController::class);
