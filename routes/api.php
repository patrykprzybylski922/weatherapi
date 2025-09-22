<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WeatherController;

Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->get('weather', [WeatherController::class, 'show']);
