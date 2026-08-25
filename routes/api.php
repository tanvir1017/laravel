<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserProfileController;


Route::get('/users', [
    UserProfileController::class,
    'index'
]);


Route::get('/users/{id}', [
    UserProfileController::class,
    'show'
]);


Route::post('/users', [
    UserProfileController::class,
    'store'
]);