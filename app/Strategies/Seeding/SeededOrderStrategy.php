<?php

namespace App\Strategies\Seeding;

use App\Contracts\Strategies\SeedingStrategyInterface;
use App\Enums\SeedingMode;
use App\Models\Participant;
use Illuminate\Support\Collection;

class SeededOrderStrategy implements SeedingStrategyInterface
{
    public function mode(): SeedingMode
    {
        return SeedingMode::Seeded;
    }

    public function order(Collection $participants): Collection
    {
        return $participants
            ->sortBy([
                fn (Participant $a, Participant $b): int => $a->seed <=> $b->seed,
                fn (Participant $a, Participant $b): int => $a->id <=> $b->id,
            ])
            ->values();
    }
}
