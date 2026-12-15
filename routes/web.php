<?php

use App\Http\Controllers\DistributeurController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\SeanceController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/films');

Route::get('/films', [FilmController::class, 'index'])
    ->name('films.index');

Route::get('/film/{id}', [FilmController::class, 'show'])
    ->whereNumber('id')
    ->name('films.show');

Route::get('/genre/{id}', [GenreController::class, 'show'])
    ->whereNumber('id')
    ->name('genres.show');

Route::get('/distributeur/{id}', [DistributeurController::class, 'show'])
    ->whereNumber('id')
    ->name('distributeurs.show');

Route::get('/seances', [SeanceController::class, 'index'])
    ->name('seances.index');

Route::get('/seances/create', [SeanceController::class, 'create'])
    ->name('seances.create');

Route::post('/seances', [SeanceController::class, 'store'])
    ->name('seances.store');
