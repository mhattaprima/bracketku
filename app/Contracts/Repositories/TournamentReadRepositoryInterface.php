<?php

namespace App\Contracts\Repositories;

use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TournamentReadRepositoryInterface
{
    /**
     * Paginate tournaments for public discovery views and API endpoints.
     *
     * @return LengthAwarePaginator<int, Tournament>
     */
    public function paginatePublic(
        int $perPage = 12,
        ?string $category = null,
        ?TournamentStatus $status = null,
    ): LengthAwarePaginator;

    /**
     * List all tournaments created by a specific organizer.
     *
     * @return Collection<int, Tournament>
     */
    public function listByOrganizer(User $organizer): Collection;

    /**
     * Load a tournament by its public slug with full bracket relations.
     */
    public function findBySlugWithBracket(string $slug): ?Tournament;

    /**
     * Load a tournament by primary key with participants and bracket matches.
     */
    public function findByIdWithDetails(int $id): ?Tournament;

    /**
     * Check whether a tournament slug is already taken.
     */
    public function slugExists(string $slug, ?int $ignoreId = null): bool;
}
