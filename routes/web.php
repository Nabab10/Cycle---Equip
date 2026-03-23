<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;



Route::get('/', [LoginController::class, 'login']);
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::get('/accueil', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});