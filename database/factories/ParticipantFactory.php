<?php

namespace Database\Factories;

use App\Models\Participant;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participant>
 */
class ParticipantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory(),
            'name' => 'Tim '.fake()->unique()->word(),
            'seed' => fake()->numberBetween(1, 32),
            'is_eliminated' => false,
        ];
    }
}
