<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;




Route::get('/login', [AuthController::class, 'loginView'])->name("user.login");
Route::get('/register', [AuthController::class, 'registerView'])->name("user.register");

Route::get('/', [HomeController::class, 'index'])->name("home");
Route::get('/products', [ProductController::class, 'index'])->name("products.index");
