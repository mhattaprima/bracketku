<?php

namespace App\Repositories;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Enums\MatchStatus;
use App\Models\BracketMatch;
use App\Models\Tournament;
use Illuminate\Support\Collection;

class EloquentMatchRepository implements MatchRepositoryInterface
{
    public function listByTournament(Tournament $tournament): Collection
    {
        return $tournament->matches()
            ->with([
                'participant1:id,name,seed,is_eliminated',
                'participant2:id,name,seed,is_eliminated',
                'winner:id,name,seed',
            ])
            ->get();
    }

    public function findByIdForUpdate(int $matchId): ?BracketMatch
    {
        return BracketMatch::query()
            ->lockForUpdate()
            ->find($matchId);
    }

    public function create(array $attributes): BracketMatch
    {
        return BracketMatch::query()->create($attributes);
    }

    public function update(BracketMatch $match, array $attributes): BracketMatch
    {
        $match->update($attributes);

        return $match->refresh();
    }

    public function deleteByTournament(Tournament $tournament): void
    {
        BracketMatch::query()
            ->where('tournament_id', $tournament->id)
            ->delete();
    }

    public function countByTournament(Tournament $tournament): int
    {
        return BracketMatch::query()
            ->where('tournament_id', $tournament->id)
            ->count();
    }

    public function countUnfinishedByTournament(Tournament $tournament): int
    {
        return BracketMatch::query()
            ->where('tournament_id', $tournament->id)
            ->where('status', '!=', MatchStatus::Completed->value)
            ->count();
    }
}
