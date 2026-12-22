<?php

namespace App\Services;

use App\Contracts\Strategies\SeedingStrategyInterface;
use App\Enums\SeedingMode;
use InvalidArgumentException;

class SeedingStrategyRegistry
{
    /** @var array<string, SeedingStrategyInterface> */
    private array $strategies = [];

    /**
     * @param  iterable<int, SeedingStrategyInterface>  $strategies
     */
    public function __construct(iterable $strategies = [])
    {
        foreach ($strategies as $strategy) {
            $this->register($strategy);
        }
    }

    public function register(SeedingStrategyInterface $strategy): void
    {
        $this->strategies[$strategy->mode()->value] = $strategy;
    }

    public function resolve(SeedingMode $mode): SeedingStrategyInterface
    {
        return $this->strategies[$mode->value]
            ?? throw new InvalidArgumentException("Mode seeding '{$mode->value}' belum didukung.");
    }
}
