<?php

namespace App\Strategies\Seeding;

use App\Contracts\Strategies\SeedingStrategyInterface;
use App\Enums\SeedingMode;
use Illuminate\Support\Collection;

class RandomOrderStrategy implements SeedingStrategyInterface
{
    public function mode(): SeedingMode
    {
        return SeedingMode::Random;
    }

    public function order(Collection $participants): Collection
    {
        return $participants->shuffle()->values();
    }
}
