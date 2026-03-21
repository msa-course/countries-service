<?php

declare(strict_types=1);

use App\Http\Controllers\CountriesController;
use Illuminate\Support\Facades\Route;

Route::get('countries', [CountriesController::class, 'index']);
Route::get('countries/{id}', [CountriesController::class, 'show']);
Route::post('countries', [CountriesController::class, 'store']);
Route::patch('countries/{id}', [CountriesController::class, 'update']);
Route::delete('countries/{id}', [CountriesController::class, 'destroy']);

Route::get('countries/{id}/weather', [CountriesController::class, 'weather']);
