<?php

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(\App\Http\Middleware\ApiJson::class)->group(function () {
    Route::get('films', [CatalogController::class, 'films']);
    Route::get('films/{id}', [CatalogController::class, 'film']);
    Route::get('films/{id}/reviews', [CatalogController::class, 'reviews']);
    Route::get('categories', [CatalogController::class, 'categories']);
    Route::get('countries', [CatalogController::class, 'countries']);
    Route::get('genders', [CatalogController::class, 'genders']);
    Route::post('auth/signup', [AuthController::class, 'signup'])->middleware('throttle:10,1');
    Route::post('auth/signin', [AuthController::class, 'signin'])->middleware('throttle:10,1');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/signout', [AuthController::class, 'signout']);
        Route::get('users/{id}', [AccountController::class, 'show']);
        Route::put('users', [AccountController::class, 'update']);
        Route::delete('users', [AccountController::class, 'destroy']);
        Route::get('users/{userId}/reviews', [AccountController::class, 'reviews']);
        Route::post('users/{userId}/reviews', [AccountController::class, 'storeReview']);
        Route::delete('users/{userId}/reviews/{id}', [AccountController::class, 'destroyReview']);
        Route::get('users/{userId}/ratings', [AccountController::class, 'ratings']);
        Route::post('users/{userId}/ratings', [AccountController::class, 'storeRating']);
        Route::delete('users/{userId}/ratings/{id}', [AccountController::class, 'destroyRating']);
    });
});
