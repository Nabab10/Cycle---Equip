<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppareilController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SocieteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/', [LoginController::class, 'authenticate'])->name('login.post');


Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [LoginController::class, 'logout'])->name('logout');
    Route::get('/tableau-de-bord', [HomeController::class, 'index'])->name('home');
    Route::get('/appareils/recherche', [AppareilController::class, 'search'])->name('appareils.search');
    Route::post('/appareils/export', [AppareilController::class, 'export'])->name('appareils.export');
    Route::post('/appareils/actions', [ActionController::class, 'store'])->name('actions.store');
    Route::get('/appareils/{id}/fiche', [FicheController::class, 'show'])->whereNumber('id')->name('fiche.show');
    Route::get('/appareils/{id}/fiche/telechargement', [FicheController::class, 'download'])->whereNumber('id')->name('fiche.download');

    Route::resource('appareils', AppareilController::class);
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/societes', [SocieteController::class, 'store'])->name('societes.store');
        Route::post('/societes/{id}', [SocieteController::class, 'update'])->name('societes.update');
        Route::get('/societes/{id}', [SocieteController::class, 'show'])->name('societes.show');

        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::get('/utilisateurs/recherche', [UserController::class, 'search'])->name('users.search');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::post('/utilisateurs/edit/{id}', [UserController::class, 'update'])->name('users.update');
        Route::post('/utilisateurs/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/utilisateurs/{id}/reinitialiser-mot-de-passe', [UserController::class, 'resetPassword'])->name('users.resetPassword');

        Route::get('/journaux', [LogController::class, 'log'])->name('logs.index');
        Route::get('/journaux/recherche', [LogController::class, 'recherche'])->name('logs.search');
    });
});
