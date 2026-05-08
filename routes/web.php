<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PagesController;


Route::middleware('auth')->group(function () {
    Route::get('/',[PagesController::class,'index'])->name('index');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('/login', [AuthController::class, 'LoginPage'])->name('loginpage');
    Route::post('/login', [AuthController::class, 'Login'])->name('login');
    Route::get('/register', [AuthController::class, 'RegisterPage'])->name('registerpage');
    Route::post('/register', [AuthController::class, 'Register'])->name('register');
});
