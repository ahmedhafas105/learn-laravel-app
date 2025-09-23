<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return redirect()->route('user.login');
    });

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name("user.login");
    Route::post('/login', [AuthController::class, 'loginPost'])->name("user.login.post");
    Route::post('/register', [AuthController::class, 'registerPost'])->name("user.register.post");
    Route::get('/register', [AuthController::class, 'registerView'])->name("user.register");
});


Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/products', [ProductController::class, 'index'])->name("products.index");
    Route::post('/logout', [AuthController::class, 'logout'])->name("user.logout");
});
