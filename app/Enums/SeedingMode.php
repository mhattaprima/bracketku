<?php

namespace App\Enums;

enum SeedingMode: string
{
    case Seeded = 'seeded';
    case Random = 'random';

    public function label(): string
    {
        return match ($this) {
            self::Seeded => 'Urutan Seed',
            self::Random => 'Acak (Random)',
        };
    }
}
