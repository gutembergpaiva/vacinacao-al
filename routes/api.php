<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\VaccinationPointController;
use Illuminate\Support\Facades\Route;

Route::get('/cities', [CityController::class, 'index']);
Route::get('/cities/{id}', [CityController::class, 'show'])->whereNumber('id');
Route::post('/cities', [CityController::class, 'store']);
Route::patch('/cities/{id}', [CityController::class, 'update'])->whereNumber('id');
Route::delete('/cities/{id}', [CityController::class, 'destroy'])->whereNumber('id');
Route::get('/vaccination-points/{cityId}', [VaccinationPointController::class, 'index'])->whereNumber('cityId');
Route::get('/vaccination-points/{id}/details', [VaccinationPointController::class, 'show'])->whereNumber('id');
Route::post('/vaccination-points', [VaccinationPointController::class, 'store']);
Route::patch('/vaccination-points/{id}', [VaccinationPointController::class, 'update'])->whereNumber('id');
Route::delete('/vaccination-points/{id}', [VaccinationPointController::class, 'destroy'])->whereNumber('id');
