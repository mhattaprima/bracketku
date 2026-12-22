<?php

namespace App\Enums;

enum TournamentStatus: string
{
    case Draft = 'draft';
    case Ongoing = 'ongoing';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Ongoing => 'Berlangsung',
            self::Completed => 'Selesai',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'slate',
            self::Ongoing => 'amber',
            self::Completed => 'emerald',
        };
    }
}
