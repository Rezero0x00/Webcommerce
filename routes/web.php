<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::middleware(['guest'])->group(function () {
    // authentication
    Route::get("/register",[AuthController::class, 'register'])-> name('register');
    Route::get("/login",[AuthController::class, 'login'])-> name('login');
    Route::post("/register", [AuthController::class, 'createUser']);
    Route::post("/login", [AuthController::class,'authenticate']);
});

Route::middleware(['auth'])->group(function () {
    Route::delete("/logout", [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['admin'])->group(function () {

    // umum
    Route::get("/admin",[AdminController::class, 'admin'])-> name('admin');
    // Route::get("/admin/users",[AdminController::class, 'users'])-> name('users');
    Route::get("/admin/categories",[AdminController::class, 'categories'])-> name('categories');
    Route::get("/admin/products",[AdminController::class, 'products'])-> name('products');

    // management
    Route::resource('/admin/users', \App\Http\Controllers\UserController::class);
    Route::resource('/admin/categories', \App\Http\Controllers\CategoryController::class);
});