<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\GeographyController;
use Illuminate\Support\Facades\Route;

Route::prefix('/public')->group(function () {
    Route::prefix('/auth')->group(function () {
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/verify', [AuthController::class, 'verify']);
        Route::post('/register', [UserController::class, 'store']);
    });

    // Geography routes (public for location selection)
    Route::prefix('/geo')->group(function () {
        Route::get('/provinces', [GeographyController::class, 'getProvinces']);
        Route::get('/districts/{id}', [GeographyController::class, 'getDistrictsByProvinceID']);
        Route::get('/communes/{id}', [GeographyController::class, 'getCommunesByDistrictID']);
        Route::get('/villages/{id}', [GeographyController::class, 'getVillagesByCommuneID']);
        Route::get('/bulk', [GeographyController::class, 'getBulkLocationData']);
        Route::post('/clear-cache', [GeographyController::class, 'clearCache']);
    });
});

Route::middleware(['authenticate'])->prefix('/private')->group(function () {
    Route::prefix('/auth')->group(function () {
        Route::get('/user', [AuthController::class, 'getLoggedUser']);
    });

    Route::apiResource('user', UserController::class);

    Route::prefix('/manage')->group(function () {});
});