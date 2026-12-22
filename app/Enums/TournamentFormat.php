<?php

namespace App\Enums;

enum TournamentFormat: string
{
    case SingleElimination = 'single_elimination';

    public function label(): string
    {
        return match ($this) {
            self::SingleElimination => 'Single Elimination',
        };
    }
}
