<?php

namespace App\Services;

use App\Contracts\Repositories\MatchRepositoryInterface;
use App\Contracts\Repositories\ParticipantRepositoryInterface;
use App\Contracts\Repositories\TournamentWriteRepositoryInterface;
use App\Enums\MatchStatus;
use App\Enums\TournamentStatus;
use App\Models\BracketMatch;
use App\Models\Tournament;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MatchResultService
{
    public function __construct(
        private readonly MatchRepositoryInterface $matches,
        private readonly ParticipantRepositoryInterface $participants,
        private readonly TournamentWriteRepositoryInterface $tournaments,
    ) {}

    /**
     * Record final match scores, eliminate the loser, advance the winner,
     * and complete the tournament if this was the final match.
     *
     * @throws DomainException|InvalidArgumentException
     */
    public function submit(Tournament $tournament, BracketMatch $match, int $score1, int $score2): BracketMatch
    {
        if ($tournament->status !== TournamentStatus::Ongoing) {
            throw new DomainException('Skor hanya dapat dimasukkan saat turnamen sedang berlangsung.');
        }

        if ($score1 < 0 || $score2 < 0) {
            throw new InvalidArgumentException('Skor tidak boleh negatif.');
        }

        if ($score1 === $score2) {
            throw new InvalidArgumentException('Skor tidak boleh seri pada format eliminasi gugur.');
        }

        return DB::transaction(function () use ($tournament, $match, $score1, $score2): BracketMatch {
            $locked = $this->matches->findByIdForUpdate($match->id);

            if ($locked === null || $locked->tournament_id !== $tournament->id) {
                throw new DomainException('Pertandingan tidak ditemukan pada turnamen ini.');
            }

            if (! $locked->isPlayable()) {
                throw new DomainException('Pertandingan ini belum siap dimainkan atau sudah selesai.');
            }

            $winnerId = $score1 > $score2 ? $locked->participant1_id : $locked->participant2_id;
            $loserId = $score1 > $score2 ? $locked->participant2_id : $locked->participant1_id;

            $updated = $this->matches->update($locked, [
                'score1' => $score1,
                'score2' => $score2,
                'winner_id' => $winnerId,
                'status' => MatchStatus::Completed,
                'played_at' => now(),
            ]);

            if ($loserId !== null) {
                $loser = $this->participants->findById($loserId);
                if ($loser !== null) {
                    $this->participants->update($loser, ['is_eliminated' => true]);
                }
            }

            if ($updated->next_match_id !== null && $updated->next_slot !== null && $winnerId !== null) {
                $this->advanceWinner($updated->next_match_id, $updated->next_slot, $winnerId);
            } else {
                $this->tournaments->update($tournament, [
                    'status' => TournamentStatus::Completed,
                    'winner_participant_id' => $winnerId,
                ]);
            }

            return $updated;
        });
    }

    private function advanceWinner(int $nextMatchId, int $slot, int $winnerId): void
    {
        $nextMatch = $this->matches->findByIdForUpdate($nextMatchId);
        if ($nextMatch === null) {
            return;
        }

        $slotColumn = $slot === 1 ? 'participant1_id' : 'participant2_id';
        $updates = [$slotColumn => $winnerId];

        $otherSlotFilled = $slot === 1
            ? $nextMatch->participant2_id !== null
            : $nextMatch->participant1_id !== null;

        if ($otherSlotFilled) {
            $updates['status'] = MatchStatus::Ready;
        }

        $this->matches->update($nextMatch, $updates);
    }
}
