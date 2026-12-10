<?php

use App\Http\Controllers\Api\DepartementApiController;
use App\Http\Controllers\Api\FiliereApiController;
use App\Http\Controllers\Api\NiveauApiController;
use App\Http\Controllers\Api\SalleApiController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => response()->json([
    'application' => config('app.name'),
    'statut' => 'ok',
    'date' => now()->toIso8601String(),

]));

// Salles : les 5 routes REST (index, store, show, update, destroy)
Route::apiResource('salles', SalleApiController::class);
Route::apiResource('departements', DepartementApiController::class);
Route::apiResource('filieres', FiliereApiController::class);
Route::apiResource('niveaux', NiveauApiController::class)
    ->parameters(['niveaux' => 'niveau']);
