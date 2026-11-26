<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\TacheController;

Route::get('/taches', [TacheController::class, 'index']);
Route::post('/taches', [TacheController::class, 'store']);
Route::put('/taches/{tache}', [TacheController::class, 'update']);
Route::delete('/taches/{tache}', [TacheController::class, 'destroy']);
