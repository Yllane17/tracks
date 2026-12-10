<?php

use App\Http\Controllers\ClasseResourceController;
use App\Http\Controllers\DepartementResourceController;
use App\Http\Controllers\EnseignantResourceController;
use App\Http\Controllers\EtudiantResourceController;
use App\Http\Controllers\FiliereResourceController;
use App\Http\Controllers\HomeResourceController;
use App\Http\Controllers\NiveauResourceController;
use App\Http\Controllers\OperationsResourceController;
use App\Http\Controllers\ParentResourceController;
use App\Http\Controllers\ResponsableAcademiqueResourceController;
use App\Http\Controllers\RolePermissionResourceController;
use App\Http\Controllers\UserResourceController;
use Illuminate\Support\Facades\Route;

// La route de la page d'accueil qui est la page Welcome
Route::get('/', [HomeResourceController::class, 'index'])->name('home');

Route::get('/gestion/{module}', [OperationsResourceController::class, 'index'])->name('operations.index');
Route::post('/gestion/{module}', [OperationsResourceController::class, 'store'])->name('operations.store');
Route::put('/gestion/{module}/{record}', [OperationsResourceController::class, 'update'])->name('operations.update');
Route::delete('/gestion/{module}/{record}', [OperationsResourceController::class, 'destroy'])->name('operations.destroy');

Route::prefix('users')
    ->name('users.')
    ->controller(UserResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('store');
        Route::post('/import', 'import')->name('import');
        Route::get('/show/{user}', 'show')->name('show');
        Route::put('/update/{user}', 'update')->name('update');
        Route::delete('/delete/{user}', 'destroy')->name('destroy');
    });

Route::get('/departement', [DepartementResourceController::class, 'index']);


Route::prefix('departement')

    ->name('departement.')

    ->controller(DepartementResourceController::class)

    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{departement}', 'update')->name('update');
        Route::delete('/delete/{departement}', 'destroy')->name('delete');
    });

Route::get('/filiere', [FiliereResourceController::class, 'index']);


Route::prefix('filiere')
    ->name('filiere.')
    ->controller(FiliereResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{filiere}', 'update')->name('update');
        Route::delete('/delete/{filiere}', 'destroy')->name('delete');
    });


Route::prefix('niveau')
    ->name('niveau.')
    ->controller(NiveauResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{niveau}', 'update')->name('update');
        Route::delete('/delete/{niveau}', 'destroy')->name('delete');
    });

Route::prefix('classe')
    ->name('classe.')
    ->controller(ClasseResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{classe}', 'update')->name('update');
        Route::delete('/delete/{classe}', 'destroy')->name('delete');
    });

Route::prefix('etudiant')
    ->name('etudiant.')
    ->controller(EtudiantResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{etudiant}', 'update')->name('update');
        Route::delete('/delete/{etudiant}', 'destroy')->name('delete');
    });


Route::prefix('enseignant')
    ->name('enseignant.')
    ->controller(EnseignantResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{enseignant}', 'update')->name('update');
        Route::delete('/delete/{enseignant}', 'destroy')->name('delete');
    });

Route::prefix('responsableAcademique')
    ->name('responsableAcademique.')
    ->controller(ResponsableAcademiqueResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{responsableAcademique}', 'update')->name('update');
        Route::delete('/delete/{responsableAcademique}', 'destroy')->name('delete');
    });

Route::prefix('parent')
    ->name('parent.')
    ->controller(ParentResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{parent}', 'update')->name('update');
        Route::delete('/delete/{parent}', 'destroy')->name('delete');
    });


Route::prefix('rolePermission')
    ->name('rolePermission.')
    ->controller(RolePermissionResourceController::class)
    ->group(function () {
        Route::get('/index', 'index')->name('index');
        Route::post('/store', 'store')->name('create');
        Route::put('/update/{rolePermission}', 'update')->name('update');
        Route::delete('/delete/{rolePermission}', 'destroy')->name('delete');
    });
