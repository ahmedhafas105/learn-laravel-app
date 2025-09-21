<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index'])->name("products.index");
Route::get('/login', [AuthController::class, 'loginView'])->name("user.login");
Route::get('/register', [AuthController::class, 'registerView'])->name("user.register");