<?php

namespace App\Repositories;

use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Support\Collection;

class EloquentParticipantRepository implements ParticipantRepositoryInterface
{
    public function listByTournament(Tournament $tournament): Collection
    {
        return $tournament->participants()->get();
    }

    public function findById(int $id): ?Participant
    {
        return Participant::query()->find($id);
    }

    public function countByTournament(Tournament $tournament): int
    {
        return $tournament->participants()->count();
    }

    public function maxSeed(Tournament $tournament): int
    {
        return (int) ($tournament->participants()->max('seed') ?? 0);
    }

    public function nameExists(Tournament $tournament, string $name, ?int $ignoreId = null): bool
    {
        return Participant::query()
            ->where('tournament_id', $tournament->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($name))])
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    public function create(Tournament $tournament, array $attributes): Participant
    {
        return $tournament->participants()->create($attributes);
    }

    public function update(Participant $participant, array $attributes): Participant
    {
        $participant->update($attributes);

        return $participant->refresh();
    }

    public function delete(Participant $participant): void
    {
        $participant->delete();
    }

    public function resetElimination(Tournament $tournament): void
    {
        Participant::query()
            ->where('tournament_id', $tournament->id)
            ->update(['is_eliminated' => false]);
    }
}
