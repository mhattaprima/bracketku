<?php

namespace Database\Seeders;

use App\Enums\MatchStatus;
use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use App\Enums\TournamentStatus;
use App\Models\BracketMatch;
use App\Models\Participant;
use App\Models\Tournament;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoTournamentSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::firstOrCreate(
            ['email' => 'demo@bracketku.test'],
            [
                'name' => 'Panitia Demo',
                'password' => Hash::make('password'),
            ]
        );

        $this->seedFutsalDraft($organizer);
        $this->seedMlbbOngoing($organizer);
    }

    private function seedFutsalDraft(User $organizer): void
    {
        $tournament = Tournament::firstOrCreate(
            ['slug' => 'cup-futsal-smk-2026'],
            [
                'user_id' => $organizer->id,
                'name' => 'Cup Futsal SMK 2026',
                'category' => 'Futsal',
                'description' => 'Turnamen futsal antarkelas dengan 6 tim (siap di-generate otomatis lengkap dengan BYE).',
                'format' => TournamentFormat::SingleElimination,
                'seeding_mode' => SeedingMode::Seeded,
                'status' => TournamentStatus::Draft,
                'start_date' => '2026-12-28',
            ]
        );

        $teams = [
            'XII RPL 1',
            'XII RPL 2',
            'XII TKJ 1',
            'XII TKJ 2',
            'XI RPL 1',
            'XI DKV 1',
        ];

        foreach ($teams as $index => $teamName) {
            Participant::firstOrCreate(
                ['tournament_id' => $tournament->id, 'name' => $teamName],
                ['seed' => $index + 1, 'is_eliminated' => false]
            );
        }
    }

    private function seedMlbbOngoing(User $organizer): void
    {
        $tournament = Tournament::firstOrCreate(
            ['slug' => 'mlbb-classmeet-season-4'],
            [
                'user_id' => $organizer->id,
                'name' => 'MLBB Classmeet Season 4',
                'category' => 'MLBB',
                'description' => 'Turnamen Mobile Legends 8 tim yang sedang berjalan di babak perempat final.',
                'format' => TournamentFormat::SingleElimination,
                'seeding_mode' => SeedingMode::Seeded,
                'status' => TournamentStatus::Ongoing,
                'start_date' => '2026-12-22',
            ]
        );

        $teamNames = [
            'Garuda Squad',
            'Pixel Storm',
            'Nusantara Five',
            'Byte Raiders',
            'RPL Legends',
            'Cyber Hawks',
            'Zero Ping',
            'Night Owls',
        ];

        $participants = [];
        foreach ($teamNames as $index => $teamName) {
            $participants[$index + 1] = Participant::firstOrCreate(
                ['tournament_id' => $tournament->id, 'name' => $teamName],
                ['seed' => $index + 1, 'is_eliminated' => false]
            );
        }

        if ($tournament->matches()->exists()) {
            return;
        }

        $final = BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 3,
            'match_number' => 1,
            'status' => MatchStatus::Pending,
        ]);

        $semi1 = BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 2,
            'match_number' => 1,
            'next_match_id' => $final->id,
            'next_slot' => 1,
            'participant1_id' => $participants[1]->id,
            'participant2_id' => $participants[4]->id,
            'status' => MatchStatus::Ready,
        ]);

        $semi2 = BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 2,
            'match_number' => 2,
            'next_match_id' => $final->id,
            'next_slot' => 2,
            'status' => MatchStatus::Pending,
        ]);

        // Completed QF1 (Seed 1 vs Seed 8)
        BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'match_number' => 1,
            'next_match_id' => $semi1->id,
            'next_slot' => 1,
            'participant1_id' => $participants[1]->id,
            'participant2_id' => $participants[8]->id,
            'score1' => 2,
            'score2' => 0,
            'winner_id' => $participants[1]->id,
            'status' => MatchStatus::Completed,
            'played_at' => now()->subHours(2),
        ]);
        $participants[8]->update(['is_eliminated' => true]);

        // Completed QF2 (Seed 4 vs Seed 5)
        BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'match_number' => 2,
            'next_match_id' => $semi1->id,
            'next_slot' => 2,
            'participant1_id' => $participants[4]->id,
            'participant2_id' => $participants[5]->id,
            'score1' => 2,
            'score2' => 1,
            'winner_id' => $participants[4]->id,
            'status' => MatchStatus::Completed,
            'played_at' => now()->subHour(),
        ]);
        $participants[5]->update(['is_eliminated' => true]);

        // Ready QF3 (Seed 2 vs Seed 7)
        BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'match_number' => 3,
            'next_match_id' => $semi2->id,
            'next_slot' => 1,
            'participant1_id' => $participants[2]->id,
            'participant2_id' => $participants[7]->id,
            'status' => MatchStatus::Ready,
        ]);

        // Ready QF4 (Seed 3 vs Seed 6)
        BracketMatch::create([
            'tournament_id' => $tournament->id,
            'round' => 1,
            'match_number' => 4,
            'next_match_id' => $semi2->id,
            'next_slot' => 2,
            'participant1_id' => $participants[3]->id,
            'participant2_id' => $participants[6]->id,
            'status' => MatchStatus::Ready,
        ]);
    }
}
