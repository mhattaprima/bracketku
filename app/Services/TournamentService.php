<?php

namespace App\Services;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Contracts\Repositories\TournamentWriteRepositoryInterface;
use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\Tournament;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class TournamentService
{
    public function __construct(
        private readonly TournamentWriteRepositoryInterface $tournaments,
        private readonly MatchRepositoryInterface $matches,
        private readonly ParticipantRepositoryInterface $participants,
        private readonly SlugGenerator $slugGenerator,
    ) {}

    /**
     * Create a new draft tournament owned by the organizer.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(User $organizer, array $data): Tournament
    {
        return $this->tournaments->create([
            'user_id' => $organizer->id,
            'name' => trim((string) $data['name']),
            'slug' => $this->slugGenerator->generateUnique((string) $data['name']),
            'category' => trim((string) ($data['category'] ?? 'Esports')),
            'description' => isset($data['description']) ? trim((string) $data['description']) : null,
            'format' => $data['format'] ?? TournamentFormat::SingleElimination,
            'seeding_mode' => $data['seeding_mode'] ?? SeedingMode::Seeded,
            'status' => TournamentStatus::Draft,
            'start_date' => $data['start_date'] ?? null,
        ]);
    }

    /**
     * Update tournament metadata (regenerating slug if name changed).
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Tournament $tournament, array $data): Tournament
    {
        $name = trim((string) $data['name']);
        $attributes = [
            'name' => $name,
            'category' => trim((string) ($data['category'] ?? $tournament->category)),
            'description' => isset($data['description']) ? trim((string) $data['description']) : null,
            'seeding_mode' => $data['seeding_mode'] ?? $tournament->seeding_mode,
            'start_date' => $data['start_date'] ?? null,
        ];

        if ($name !== $tournament->name) {
            $attributes['slug'] = $this->slugGenerator->generateUnique($name, $tournament->id);
        }

        return $this->tournaments->update($tournament, $attributes);
    }

    /**
     * Delete a tournament and all associated records.
     */
    public function delete(Tournament $tournament): void
    {
        $this->tournaments->delete($tournament);
    }

    /**
     * Clear generated matches and restore the tournament to Draft status.
     *
     * @throws DomainException
     */
    public function resetBracket(Tournament $tournament): Tournament
    {
        if ($tournament->status === TournamentStatus::Draft) {
            throw new DomainException('Turnamen masih berstatus Draft dan belum memiliki bracket untuk di-reset.');
        }

        return DB::transaction(function () use ($tournament): Tournament {
            $this->matches->deleteByTournament($tournament);
            $this->participants->resetElimination($tournament);

            return $this->tournaments->update($tournament, [
                'status' => TournamentStatus::Draft,
                'winner_participant_id' => null,
            ]);
        });
    }
}
