<?php

namespace App\Services;

use App\Contracts\Strategies\BracketStrategyInterface;
use App\Enums\TournamentFormat;
use InvalidArgumentException;

class BracketStrategyRegistry
{
    /** @var array<string, BracketStrategyInterface> */
    private array $strategies = [];

    /**
     * @param  iterable<int, BracketStrategyInterface>  $strategies
     */
    public function __construct(iterable $strategies = [])
    {
        foreach ($strategies as $strategy) {
            $this->register($strategy);
        }
    }

    public function register(BracketStrategyInterface $strategy): void
    {
        $this->strategies[$strategy->format()->value] = $strategy;
    }

    public function resolve(TournamentFormat $format): BracketStrategyInterface
    {
        return $this->strategies[$format->value]
            ?? throw new InvalidArgumentException("Format turnamen '{$format->value}' belum didukung.");
    }
}
