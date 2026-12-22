<?php

namespace App\Contracts\Repositories;

use App\Models\BracketMatch;
use App\Models\Tournament;
use Illuminate\Support\Collection;

interface MatchRepositoryInterface
{
    /**
     * List all bracket matches for a tournament ordered by round and match number.
     *
     * @return Collection<int, BracketMatch>
     */
    public function listByTournament(Tournament $tournament): Collection;

    /**
     * Fetch a match row with a pessimistic lock inside a DB transaction.
     */
    public function findByIdForUpdate(int $matchId): ?BracketMatch;

    /**
     * Persist a new match row.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): BracketMatch;

    /**
     * Update an existing match row.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function update(BracketMatch $match, array $attributes): BracketMatch;

    /**
     * Delete all matches belonging to a tournament.
     */
    public function deleteByTournament(Tournament $tournament): void;

    /**
     * Count total matches in a tournament.
     */
    public function countByTournament(Tournament $tournament): int;

    /**
     * Count matches that are not yet completed.
     */
    public function countUnfinishedByTournament(Tournament $tournament): int;
}
