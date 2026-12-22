<?php

namespace App\Http\Controllers;

use App\Enums\SeedingMode;
use App\Http\Requests\Bracket\GenerateBracketRequest;
use App\Models\Tournament;
use App\Services\BracketGeneratorService;
use App\Services\TournamentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class BracketController extends Controller
{
    public function __construct(
        private readonly BracketGeneratorService $bracketGenerator,
        private readonly TournamentService $tournamentService,
    ) {}

    public function generate(GenerateBracketRequest $request, Tournament $tournament): RedirectResponse
    {
        Gate::authorize('generateBracket', $tournament);

        $modeValue = $request->validated('seeding_mode');
        $mode = is_string($modeValue) ? SeedingMode::from($modeValue) : null;

        try {
            $this->bracketGenerator->generate($tournament, $mode);
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->withErrors(['bracket' => $e->getMessage()]);
        }

        return back()->with('status', 'Bracket berhasil dibuat dan turnamen dimulai.');
    }

    public function reset(Tournament $tournament): RedirectResponse
    {
        Gate::authorize('resetBracket', $tournament);

        try {
            $this->tournamentService->resetBracket($tournament);
        } catch (DomainException $e) {
            return back()->withErrors(['bracket' => $e->getMessage()]);
        }

        return back()->with('status', 'Bracket berhasil di-reset ke status Draft.');
    }
}
