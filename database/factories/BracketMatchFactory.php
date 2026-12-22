<?php

namespace Database\Factories;

use App\Enums\MatchStatus;
use App\Models\BracketMatch;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BracketMatch>
 */
class BracketMatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory(),
            'round' => 1,
            'match_number' => 1,
            'next_match_id' => null,
            'next_slot' => null,
            'participant1_id' => null,
            'participant2_id' => null,
            'score1' => null,
            'score2' => null,
            'winner_id' => null,
            'is_bye' => false,
            'status' => MatchStatus::Pending,
            'played_at' => null,
        ];
    }
}
