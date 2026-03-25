<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AppareilController;
use App\Http\Controllers\ActionController;

Route::post('/appareils', [AppareilController::class, 'store'])
    ->name('appareils.store')
    ->middleware('auth');



Route::get('/', [LoginController::class, 'login'])->name('login'); 
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::get('/accueil', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
Route::post('/appareils', [AppareilController::class, 'store'])
    ->name('appareils.store')
    ->middleware('auth');

Route::post('/actions', [ActionController::class, 'store'])
    ->name('actions.store')
    ->middleware('auth');
Route::resource('appareils', AppareilController::class)->middleware('auth');