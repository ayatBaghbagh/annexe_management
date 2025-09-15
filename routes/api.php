<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\DictionnaireController;
use App\Http\Controllers\API\CitoyenController;
use App\Http\Controllers\API\AdresseController;
use App\Http\Controllers\API\AnnexeController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('dictionnaires', DictionnaireController::class);
Route::apiResource('citoyens', CitoyenController::class);
Route::apiResource('adresses', AdresseController::class);
Route::apiResource('annexes', AnnexeController::class);

// Route pour analyser une adresse
Route::post('/analyser-adresse', [CitoyenController::class, 'analyserAdresse']);