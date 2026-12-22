<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BracketController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PublicTournamentController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicTournamentController::class, 'index'])->name('home');
Route::get('/t/{slug}', [PublicTournamentController::class, 'show'])->name('public.tournaments.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [TournamentController::class, 'index'])->name('dashboard');

    Route::resource('tournaments', TournamentController::class)->except(['index']);

    Route::post('/tournaments/{tournament}/participants', [ParticipantController::class, 'store'])
        ->name('tournaments.participants.store');
    Route::put('/tournaments/{tournament}/participants/{participant}', [ParticipantController::class, 'update'])
        ->name('tournaments.participants.update');
    Route::delete('/tournaments/{tournament}/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('tournaments.participants.destroy');
    Route::post('/tournaments/{tournament}/participants/shuffle', [ParticipantController::class, 'shuffle'])
        ->name('tournaments.participants.shuffle');

    Route::post('/tournaments/{tournament}/bracket/generate', [BracketController::class, 'generate'])
        ->name('tournaments.bracket.generate');
    Route::post('/tournaments/{tournament}/bracket/reset', [BracketController::class, 'reset'])
        ->name('tournaments.bracket.reset');

    Route::post('/tournaments/{tournament}/matches/{match}/result', [MatchController::class, 'submit'])
        ->name('tournaments.matches.submit');
});
