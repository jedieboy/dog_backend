<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Console\DogController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dogs', [DogController::class, 'listBreeds']);
    Route::get('/dogs/{breed}/image', [DogController::class, 'getDogImage']);
    Route::post('/dogs/{breed}/like', [DogController::class, 'likeDog']);
    Route::post('/dogs/{breed}/unlike', [DogController::class, 'unlikeDog']);

});