<?php

namespace App\Contracts\Repositories;

use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Support\Collection;

interface ParticipantRepositoryInterface
{
    /**
     * List participants of a tournament ordered by seed.
     *
     * @return Collection<int, Participant>
     */
    public function listByTournament(Tournament $tournament): Collection;

    /**
     * Find a participant by primary key.
     */
    public function findById(int $id): ?Participant;

    /**
     * Count registered participants in a tournament.
     */
    public function countByTournament(Tournament $tournament): int;

    /**
     * Return the highest assigned seed number (0 when empty).
     */
    public function maxSeed(Tournament $tournament): int;

    /**
     * Check whether a participant name already exists within the tournament.
     */
    public function nameExists(Tournament $tournament, string $name, ?int $ignoreId = null): bool;

    /**
     * Create a participant inside a tournament.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(Tournament $tournament, array $attributes): Participant;

    /**
     * Update an existing participant.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function update(Participant $participant, array $attributes): Participant;

    /**
     * Remove a participant from its tournament.
     */
    public function delete(Participant $participant): void;

    /**
     * Reset elimination flags for all participants in a tournament.
     */
    public function resetElimination(Tournament $tournament): void;
}
