<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DistributeurController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::redirect('/', '/films');

    Route::resource('films', FilmController::class)
        ->except('show')
        ->whereNumber('film');

    Route::get('/film/{id}', [FilmController::class, 'show'])
        ->whereNumber('id')
        ->name('films.show');

    Route::resource('genres', GenreController::class)
        ->except('show')
        ->whereNumber('genre');

    Route::get('/genre/{id}', [GenreController::class, 'show'])
        ->whereNumber('id')
        ->name('genres.show');

    Route::resource('distributeurs', DistributeurController::class)
        ->except('show')
        ->whereNumber('distributeur');

    Route::get('/distributeur/{id}', [DistributeurController::class, 'show'])
        ->whereNumber('id')
        ->name('distributeurs.show');

    Route::get('/seances', [SeanceController::class, 'index'])
        ->name('seances.index');

    Route::get('/seances/create', [SeanceController::class, 'create'])
        ->name('seances.create');

    Route::post('/seances', [SeanceController::class, 'store'])
        ->name('seances.store');
});
