<?php

namespace Tests\Feature;

use App\Enums\TournamentStatus;
use App\Models\Participant;
use App\Models\Tournament;
use App\Services\BracketGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_lists_and_filters_public_tournaments(): void
    {
        Tournament::factory()->create([
            'name' => 'Futsal Mania',
            'category' => 'Futsal',
            'status' => TournamentStatus::Draft,
        ]);

        Tournament::factory()->create([
            'name' => 'Valorant Clash',
            'category' => 'Valorant',
            'status' => TournamentStatus::Ongoing,
        ]);

        $this->getJson('/api/tournaments')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/tournaments?category=Futsal&status=draft')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Futsal Mania');
    }

    public function test_returns_tournament_detail_and_grouped_bracket(): void
    {
        $tournament = Tournament::factory()->create(['slug' => 'api-test-cup']);

        foreach (range(1, 4) as $seed) {
            Participant::factory()->create([
                'tournament_id' => $tournament->id,
                'name' => "Team {$seed}",
                'seed' => $seed,
            ]);
        }

        app(BracketGeneratorService::class)->generate($tournament);

        $this->getJson('/api/tournaments/api-test-cup')
            ->assertOk()
            ->assertJsonPath('data.slug', 'api-test-cup')
            ->assertJsonCount(4, 'data.participants');

        $this->getJson('/api/tournaments/api-test-cup/bracket')
            ->assertOk()
            ->assertJsonPath('data.total_rounds', 2)
            ->assertJsonPath('data.rounds.0.label', 'Semifinal')
            ->assertJsonPath('data.rounds.1.label', 'Final');
    }

    public function test_returns_404_for_unknown_slug(): void
    {
        $this->getJson('/api/tournaments/tidak-ada')->assertNotFound();
    }
}
