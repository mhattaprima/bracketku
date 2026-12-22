<?php

namespace App\Contracts\Repositories;

use App\Models\Tournament;

interface TournamentWriteRepositoryInterface
{
    /**
     * Persist a new tournament record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Tournament;

    /**
     * Update an existing tournament record.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function update(Tournament $tournament, array $attributes): Tournament;

    /**
     * Remove a tournament record and its cascading children.
     */
    public function delete(Tournament $tournament): void;
}
