<?php

namespace App\Services;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Contracts\Repositories\TournamentWriteRepositoryInterface;
use App\Enums\SeedingMode;
use App\Enums\TournamentStatus;
use App\Models\BracketMatch;
use App\Models\Tournament;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BracketGeneratorService
{
    public function __construct(
        private readonly ParticipantRepositoryInterface $participants,
        private readonly MatchRepositoryInterface $matches,
        private readonly TournamentWriteRepositoryInterface $tournaments,
        private readonly BracketStrategyRegistry $bracketStrategies,
        private readonly SeedingStrategyRegistry $seedingStrategies,
    ) {}

    /**
     * Generate a balanced bracket for a draft tournament and transition it to ongoing.
     *
     * @return Collection<int, BracketMatch>
     *
     * @throws DomainException
     */
    public function generate(Tournament $tournament, ?SeedingMode $seedingMode = null): Collection
    {
        if ($tournament->status !== TournamentStatus::Draft) {
            throw new DomainException('Bracket hanya dapat dibuat saat turnamen masih berstatus Draft.');
        }

        $mode = $seedingMode ?? $tournament->seeding_mode;
        $bracketStrategy = $this->bracketStrategies->resolve($tournament->format);
        $seedingStrategy = $this->seedingStrategies->resolve($mode);

        return DB::transaction(function () use ($tournament, $mode, $bracketStrategy, $seedingStrategy): Collection {
            $participants = $this->participants->listByTournament($tournament);
            $ordered = $seedingStrategy->order($participants);

            $this->matches->deleteByTournament($tournament);
            $this->participants->resetElimination($tournament);

            $createdMatches = $bracketStrategy->generate($tournament, $ordered);

            $this->tournaments->update($tournament, [
                'seeding_mode' => $mode,
                'status' => TournamentStatus::Ongoing,
                'winner_participant_id' => null,
            ]);

            return $createdMatches;
        });
    }
}
