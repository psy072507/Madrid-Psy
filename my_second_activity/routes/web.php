
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

// Home Page
Route::get('/', [TestController::class, 'home'])->name('home');

// About Us Page
Route::get('/about', [TestController::class, 'aboutUs'])->name('about');

// Contact Us Page
Route::get('/contact', [TestController::class, 'contactUs'])->name('contact');

// Login Page
Route::get('/login', [TestController::class, 'login'])->name('login');
