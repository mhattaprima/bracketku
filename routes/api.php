<?php

use App\Http\Controllers\Api\TournamentApiController;
use Illuminate\Support\Facades\Route;

Route::get('/tournaments', [TournamentApiController::class, 'index'])->name('api.tournaments.index');
Route::get('/tournaments/{slug}', [TournamentApiController::class, 'show'])->name('api.tournaments.show');
Route::get('/tournaments/{slug}/bracket', [TournamentApiController::class, 'bracket'])->name('api.tournaments.bracket');
