<?php

namespace App\Contracts\Strategies;

use App\Enums\TournamentFormat;
use App\Models\BracketMatch;
use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use InvalidArgumentException;

interface BracketStrategyInterface
{
    /**
     * Identify the tournament format implemented by this strategy.
     */
    public function format(): TournamentFormat;

    /**
     * Persist and return the generated match graph for the tournament.
     *
     * Implementations must accept 2..32 ordered participants and throw
     * InvalidArgumentException otherwise.
     *
     * @param  Collection<int, Participant>  $orderedParticipants
     * @return Collection<int, BracketMatch>
     *
     * @throws InvalidArgumentException
     */
    public function generate(Tournament $tournament, Collection $orderedParticipants): Collection;
}
