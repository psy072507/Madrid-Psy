<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'home'])
->name('Home');


Route::get('/', [TestController::class, 'AboutUs'])
->name('AboutUs');


Route::get('/', [TestController::class, 'ContactUs'])
->name('ContactUs');


Route::get('/', [TestController::class, 'Login'])
->name('Login');