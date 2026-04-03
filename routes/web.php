<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('index');
});


Route::get('/aboutus', function () {
    return view('layouts.aboutus');
});

Route::get('/blogdetail', function () {
    return view('layouts.blogdetails');
});

Route::get('/blog', function () {
    return view('layouts.blog');
});


Route::get('/services', function () {
    return view('layouts.service');
});

\Route::get('/team', function () {
    return view('layouts.team');
});
use App\Http\Controllers\ContactController;

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestingController;


Route::resource('products', ProductController::class)->except(['show']);

// search ke liye route
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

// Products (auth required)
Route::resource('products', ProductController::class)->middleware('auth');

// Testings (auth required)
Route::resource('testings', TestingController::class)->middleware('auth');

use App\Http\Controllers\Auth\AuthenticatedSessionController;


Route::resource('testing', TestingController::class);
Route::get('/dashboard', function () {
    return view('dashboard'); // dashboard.blade.php file create karo
})->middleware('auth')->name('dashboard');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

    use App\Http\Controllers\EmployeeController;

    Route::middleware(['auth'])->group(function () {
    Route::resource('employees', EmployeeController::class);
});

