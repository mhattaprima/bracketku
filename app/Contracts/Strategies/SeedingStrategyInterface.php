<?php

namespace App\Contracts\Strategies;

use App\Enums\SeedingMode;
use App\Models\Participant;
use Illuminate\Support\Collection;

interface SeedingStrategyInterface
{
    /**
     * Identify the seeding mode implemented by this strategy.
     */
    public function mode(): SeedingMode;

    /**
     * Return a new ordered collection containing the exact same participants
     * without mutating database state.
     *
     * @param  Collection<int, Participant>  $participants
     * @return Collection<int, Participant>
     */
    public function order(Collection $participants): Collection;
}
