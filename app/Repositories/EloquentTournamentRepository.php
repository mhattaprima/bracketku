<?php

namespace App\Repositories;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Contracts\Repositories\TournamentWriteRepositoryInterface;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EloquentTournamentRepository implements TournamentReadRepositoryInterface, TournamentWriteRepositoryInterface
{
    public function paginatePublic(
        int $perPage = 12,
        ?string $category = null,
        ?TournamentStatus $status = null,
    ): LengthAwarePaginator {
        return Tournament::query()
            ->with(['organizer:id,name', 'winner:id,name'])
            ->withCount(['participants', 'matches'])
            ->when($category !== null && $category !== '', fn ($q) => $q->where('category', $category))
            ->when($status !== null, fn ($q) => $q->where('status', $status->value))
            ->latest('updated_at')
            ->paginate($perPage);
    }

    public function listByOrganizer(User $organizer): Collection
    {
        return Tournament::query()
            ->where('user_id', $organizer->id)
            ->with(['winner:id,name'])
            ->withCount(['participants', 'matches'])
            ->latest('updated_at')
            ->get();
    }

    public function findBySlugWithBracket(string $slug): ?Tournament
    {
        return Tournament::query()
            ->where('slug', $slug)
            ->with([
                'organizer:id,name',
                'winner:id,name',
                'participants',
                'matches.participant1:id,name,seed,is_eliminated',
                'matches.participant2:id,name,seed,is_eliminated',
                'matches.winner:id,name,seed',
            ])
            ->first();
    }

    public function findByIdWithDetails(int $id): ?Tournament
    {
        return Tournament::query()
            ->with([
                'organizer:id,name',
                'winner:id,name',
                'participants',
                'matches.participant1:id,name,seed,is_eliminated',
                'matches.participant2:id,name,seed,is_eliminated',
                'matches.winner:id,name,seed',
            ])
            ->find($id);
    }

    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        return Tournament::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    public function create(array $attributes): Tournament
    {
        return Tournament::query()->create($attributes);
    }

    public function update(Tournament $tournament, array $attributes): Tournament
    {
        $tournament->update($attributes);

        return $tournament->refresh();
    }

    public function delete(Tournament $tournament): void
    {
        $tournament->delete();
    }
}
