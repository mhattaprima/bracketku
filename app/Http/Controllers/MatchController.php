<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Http\Requests\Match\SubmitMatchResultRequest;
use App\Models\BracketMatch;
use App\Models\Tournament;
use App\Services\MatchResultService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class MatchController extends Controller
{
    public function __construct(
        private readonly MatchResultService $matchResultService,
        private readonly TournamentReadRepositoryInterface $tournamentReader,
    ) {}

    public function submit(
        SubmitMatchResultRequest $request,
        Tournament $tournament,
        BracketMatch $match,
    ): JsonResponse|RedirectResponse {
        Gate::authorize('submitScore', $tournament);

        try {
            $updated = $this->matchResultService->submit(
                tournament: $tournament,
                match: $match,
                score1: (int) $request->validated('score1'),
                score2: (int) $request->validated('score2'),
            );
        } catch (DomainException|InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withErrors(['score' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            $fresh = $this->tournamentReader->findByIdWithDetails($tournament->id);

            return response()->json([
                'message' => 'Skor berhasil disimpan.',
                'match_id' => $updated->id,
                'tournament_status' => $fresh?->status->value,
                'winner_id' => $fresh?->winner_participant_id,
                'winner_name' => $fresh?->winner?->name,
            ]);
        }

        return back()->with('status', 'Skor pertandingan berhasil disimpan.');
    }
}
