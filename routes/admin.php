<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'index'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::resource('countries', \App\Http\Controllers\Admin\CountryController::class)->except('show');
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except('show');
        Route::resource('films', \App\Http\Controllers\Admin\FilmController::class);
        Route::resource('films.categories', \App\Http\Controllers\Admin\CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);
        Route::get('users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('users/{user}/restore', [\App\Http\Controllers\Admin\UserController::class, 'restore'])->name('users.restore');
        Route::get('reviews', [\App\Http\Controllers\Admin\ReviewFilmController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}/approved', [\App\Http\Controllers\Admin\ReviewFilmController::class, 'approved'])->name('reviews.approved');
        Route::delete('reviews/{review}', [\App\Http\Controllers\Admin\ReviewFilmController::class, 'destroy'])->name('reviews.destroy');
        Route::get('ratings', [\App\Http\Controllers\Admin\RatingFilmController::class, 'index'])->name('ratings.index');
        Route::delete('ratings/{rating}', [\App\Http\Controllers\Admin\RatingFilmController::class, 'destroy'])->name('ratings.destroy');
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});
