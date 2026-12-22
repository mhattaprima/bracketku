<?php

namespace App\Services;

class RoundLabelFormatter
{
    /**
     * Format a human-readable Indonesian label for a round index.
     */
    public function format(int $round, int $totalRounds): string
    {
        $remaining = $totalRounds - $round;

        return match ($remaining) {
            0 => 'Final',
            1 => 'Semifinal',
            2 => 'Perempat Final',
            3 => '16 Besar',
            4 => '32 Besar',
            default => "Ronde {$round}",
        };
    }
}
