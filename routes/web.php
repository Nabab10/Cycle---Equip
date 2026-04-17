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
    Route::get('/dashboard', [HomeController::class, 'index'])->name('home');
    Route::get('/equipements/recherche', [AppareilController::class, 'search'])->name('appareils.search');
    Route::post('/equipements/export', [AppareilController::class, 'export'])->name('appareils.export');
    Route::post('/equipements/actions', [ActionController::class, 'store'])->name('actions.store');
    Route::get('/equipements/{id}/fiche-de-vie', [FicheController::class, 'show'])->name('fiche.show');
    Route::get('/equipements/{id}/fiche-de-vie/telechargement', [FicheController::class, 'download'])->name('fiche.download');


    Route::get('/equipements', [AppareilController::class, 'index'])->name('appareils.index');
    Route::post('/equipements', [AppareilController::class, 'store'])->name('appareils.store');
    Route::post('/equipements/edit/{appareil}', [AppareilController::class, 'update'])->name('appareils.update');
    Route::delete('/equipements/{appareil}', [AppareilController::class, 'destroy'])->name('appareils.destroy');
    Route::patch('/equipements/{appareil}/desarchiver', [AppareilController::class, 'restore'])->name('appareils.restore');
    Route::get('/equipements/{appareil}', [AppareilController::class, 'show'])->name('appareils.show');

    Route::get('/equipements/{id}/actions/recherche',[FicheController::class, 'searchAction'])->name('fiches.datapart.searchAction');

    Route::prefix('admin')->name('admin.')->middleware('role:tout')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::post('/societes', [SocieteController::class, 'store'])->name('societes.store');
        Route::post('/societes/{id}', [SocieteController::class, 'update'])->name('societes.update');
        Route::get('/societes/{id}', [SocieteController::class, 'show'])->name('societes.show');
        Route::get('/search', [SocieteController::class, 'search'])->name('search');

        Route::get('/societes/{id}/utilisateurs/recherche', [SocieteController::class, 'searchDetails'])->name('societes.details.searchDetails');

        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::get('/utilisateurs/recherche', [UserController::class, 'search'])->name('users.search');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store');
        Route::post('/utilisateurs/edit/{id}', [UserController::class, 'update'])->name('users.update');
        Route::post('/utilisateurs/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/utilisateurs/{id}/reinitialiser-mot-de-passe', [UserController::class, 'resetPassword'])->name('users.resetPassword');

        Route::get('/logs', [LogController::class, 'log'])->name('logs.index');
        Route::get('/logs/recherche', [LogController::class, 'recherche'])->name('logs.search');
    });
});
