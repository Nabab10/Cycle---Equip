<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AppareilController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\AdminController;
 use App\Http\Controllers\SocieteController;
 use App\Http\Controllers\UserController;
 use App\Http\Controllers\logController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'login'])->name('login'); 
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/accueil', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // ✅ SEARCH AVANT RESOURCE (TRÈS IMPORTANT)
    Route::get('/recherche-appareils', [AppareilController::class, 'search'])
        ->name('appareils.search');

    // ✅ RESOURCE (UNE SEULE FOIS)
    Route::resource('appareils', AppareilController::class);
    Route::post('/export-appareils', [AppareilController::class, 'export'])
    ->name('appareils.export');

    // ACTIONS
    Route::post('/actions', [ActionController::class, 'store'])
        ->name('actions.store');

    // FICHES
    Route::get('/fiches/{id}', [FicheController::class, 'show'])
        ->name('fiche.show');

    Route::get('/fiches/{id}/download', [FicheController::class, 'download'])
        ->name('fiche.download');
    Route::get('/admin', [AdminController::class, 'index'])->name('pages.admin.index');


    Route::post('/societes', [SocieteController::class, 'store'])
    ->name('societes.store');
    Route::put('/societes/{id}', [SocieteController::class, 'update'])
    ->name('societes.update');
   
   // Users
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])
    ->name('users.resetPassword');
    Route::get('/index', [UserController::class, 'index'])->name('index');
    Route::get('/recherche-users', [UserController::class, 'search'])->name('users.search');

    Route::get('/details-societe/{id}', [SocieteController::class, 'show'])
    ->name('pages.admin.detailsociete');

    //Logs
    Route::get('/log', [LogController::class, 'log'])->name('log');

   

    Route::get('/recherche-logs', [LogController::class, 'recherche'])->name('logs.recherche');

});