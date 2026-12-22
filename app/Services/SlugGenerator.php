<?php

namespace App\Services;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use Illuminate\Support\Str;

class SlugGenerator
{
    public function __construct(
        private readonly TournamentReadRepositoryInterface $tournaments,
    ) {}

    public function generateUnique(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'turnamen';
        }

        $candidate = $base;
        $suffix = 2;

        while ($this->tournaments->slugExists($candidate, $ignoreId)) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }
}
