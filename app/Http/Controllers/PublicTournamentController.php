<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Enums\TournamentStatus;
use App\Services\RoundLabelFormatter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTournamentController extends Controller
{
    public function __construct(
        private readonly TournamentReadRepositoryInterface $tournaments,
        private readonly RoundLabelFormatter $roundLabels,
    ) {}

    public function index(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $statusRaw = $request->string('status')->trim()->toString();
        $status = $statusRaw !== '' ? TournamentStatus::tryFrom($statusRaw) : null;

        return view('public.index', [
            'tournaments' => $this->tournaments->paginatePublic(
                perPage: 12,
                category: $category !== '' ? $category : null,
                status: $status,
            ),
            'selectedCategory' => $category,
            'selectedStatus' => $status?->value ?? '',
            'statuses' => TournamentStatus::cases(),
        ]);
    }

    public function show(string $slug): View
    {
        $tournament = $this->tournaments->findBySlugWithBracket($slug);

        abort_if($tournament === null, 404);

        $rounds = $tournament->matches->groupBy('round')->sortKeys();
        $totalRounds = $rounds->keys()->max() ?? 0;

        return view('public.show', [
            'tournament' => $tournament,
            'rounds' => $rounds,
            'totalRounds' => (int) $totalRounds,
            'roundLabels' => $this->roundLabels,
        ]);
    }
}
