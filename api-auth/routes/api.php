<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\UpdateController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterController::class, 'store']);

Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->put('/user/update', [UpdateController::class, 'update']);