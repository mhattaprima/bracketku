<?php

namespace App\Providers;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Contracts\Repositories\TournamentWriteRepositoryInterface;
use App\Models\Tournament;
use App\Policies\TournamentPolicy;
use App\Repositories\EloquentMatchRepository;
use App\Repositories\EloquentParticipantRepository;
use App\Repositories\EloquentTournamentRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TournamentReadRepositoryInterface::class, EloquentTournamentRepository::class);
        $this->app->bind(TournamentWriteRepositoryInterface::class, EloquentTournamentRepository::class);
        $this->app->bind(ParticipantRepositoryInterface::class, EloquentParticipantRepository::class);
        $this->app->bind(MatchRepositoryInterface::class, EloquentMatchRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Tournament::class, TournamentPolicy::class);
    }
}
