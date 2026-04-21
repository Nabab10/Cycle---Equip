<?php

use App\Http\Controllers\ActionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppareilController;
use App\Http\Controllers\ConsommableController;
use App\Http\Controllers\EntrepotController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SocieteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/', [LoginController::class, 'authenticate'])->name('login.post');



Route::middleware('auth')->group(function () {

    Route::post('/deconnexion', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('home');
    Route::middleware('permission:appareils.view_all|appareils.view_own_societe|appareils.manage')->group(function () {
        Route::get('/equipements', [AppareilController::class, 'index'])->name('appareils.index');
        Route::get('/equipements/recherche', [AppareilController::class, 'search'])->name('appareils.search');
        Route::get('/equipements/{id}/fiche-de-vie', [FicheController::class, 'show'])->name('fiche.show');
        Route::get('/equipements/{id}/fiche-de-vie/telechargement', [FicheController::class, 'download'])->name('fiche.download');
        Route::get('/equipements/{id}/actions/recherche', [FicheController::class, 'searchAction'])->name('fiches.datapart.searchAction');
        Route::get('/equipements/{appareil}', [AppareilController::class, 'show'])->name('appareils.show');
    });

    Route::middleware('permission:appareils.add')->group(function () {
        Route::post('/equipements', [AppareilController::class, 'store'])->name('appareils.store');
    });

    Route::middleware('permission:appareils.export')->group(function () {
        Route::post('/equipements/export', [AppareilController::class, 'export'])->name('appareils.export');
    });

    Route::middleware('permission:appareils.manage')->group(function () {
        Route::post('/equipements/actions', [ActionController::class, 'store'])->name('actions.store');
        Route::post('/equipements/edit/{appareil}', [AppareilController::class, 'update'])->name('appareils.update');
        Route::delete('/equipements/{appareil}', [AppareilController::class, 'destroy'])->name('appareils.destroy');
        Route::patch('/equipements/{appareil}/desarchiver', [AppareilController::class, 'restore'])->name('appareils.restore');
    });

    Route::prefix('admin')->name('admin.')->middleware('permission:administration.access')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard')->middleware('permission:societes.manage');
        Route::post('/societes', [SocieteController::class, 'store'])->name('societes.store')->middleware('permission:societes.manage');
        Route::post('/societes/{id}', [SocieteController::class, 'update'])->name('societes.update')->middleware('permission:societes.manage');
        Route::delete('/societes/{id}', [SocieteController::class, 'destroy'])->name('societes.destroy')->middleware('permission:societes.manage');
        Route::patch('/societes/{id}/desarchiver', [SocieteController::class, 'restore'])->name('societes.restore')->middleware('permission:societes.manage');
        Route::get('/societes/{id}', [SocieteController::class, 'show'])->name('societes.show')->middleware('permission:societes.manage');
        Route::get('/search', [SocieteController::class, 'search'])->name('search')->middleware('permission:societes.manage');

        Route::get('/societes/{id}/utilisateurs/recherche', [SocieteController::class, 'searchDetails'])->name('societes.details.searchDetails')->middleware('permission:societes.manage');

        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index')->middleware('permission:users.manage');
        Route::get('/utilisateurs/recherche', [UserController::class, 'search'])->name('users.search')->middleware('permission:users.manage');
        Route::post('/utilisateurs', [UserController::class, 'store'])->name('users.store')->middleware('permission:users.manage');
        Route::post('/utilisateurs/edit/{id}', [UserController::class, 'update'])->name('users.update')->middleware('permission:users.manage');
        Route::post('/utilisateurs/{id}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:users.manage');
        Route::post('/utilisateurs/{id}/reinitialiser-mot-de-passe', [UserController::class, 'resetPassword'])->name('users.resetPassword')->middleware('permission:users.manage');

        Route::get('/logs', [LogController::class, 'log'])->name('logs.index')->middleware('permission:logs.view');
        Route::get('/logs/recherche', [LogController::class, 'recherche'])->name('logs.search')->middleware('permission:logs.view');

        Route::middleware('permission:roles.manage')->group(function () {
            Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
            Route::get('/roles/recherche', [RoleController::class, 'search'])->name('roles.search');
            Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');
        });

        Route::middleware('permission:entrepots.manage')->group(function () {
            Route::get('/entrepots', [EntrepotController::class, 'index'])->name('entrepots.index');
            Route::get('/entrepots/recherche', [EntrepotController::class, 'search'])->name('entrepots.search');
            Route::post('/entrepots', [EntrepotController::class, 'store'])->name('entrepots.store');
            Route::put('/entrepots/{entrepot}', [EntrepotController::class, 'update'])->name('entrepots.update');
            Route::delete('/entrepots/{entrepot}', [EntrepotController::class, 'destroy'])->name('entrepots.destroy');
            Route::patch('/entrepots/{entrepot}/desarchiver', [EntrepotController::class, 'restore'])->name('entrepots.restore');
        });
    });

    Route::middleware('permission:consommables.view_all|consommables.view_own_societe|consommables.manage')->group(function () {
        Route::get('/consommables', [ConsommableController::class, 'index'])->name('consommables.index');
        Route::get('/consommables/recherche', [ConsommableController::class, 'index'])->name('consommables.search');
        Route::get('/consommables/{consommable}', [ConsommableController::class, 'show'])->name('consommables.show');
    });

    Route::middleware('permission:consommables.add')->group(function () {
        Route::post('/consommables', [ConsommableController::class, 'store'])->name('consommables.store');
    });

    Route::middleware('permission:consommables.manage')->group(function () {
        Route::put('/consommables/{consommable}', [ConsommableController::class, 'update'])->name('consommables.update');
        Route::delete('/consommables/{consommable}', [ConsommableController::class, 'destroy'])->name('consommables.destroy');
    });

    Route::middleware('permission:consommables.movements.manage')->group(function () {
        Route::post('/consommables/{consommable}/mouvements', [ConsommableController::class, 'movement'])->name('consommables.movement');
    });

    Route::middleware('permission:consommables.export')->group(function () {
        Route::get('/consommables/{consommable}/export/excel', [ConsommableController::class, 'exportExcel'])->name('consommables.export.excel');
        Route::get('/consommables/{consommable}/export/pdf', [ConsommableController::class, 'exportPdf'])->name('consommables.export.pdf');
    });
});
