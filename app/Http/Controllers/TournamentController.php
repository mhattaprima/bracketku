<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\TournamentReadRepositoryInterface;
use App\Enums\SeedingMode;
use App\Enums\TournamentFormat;
use App\Http\Requests\Tournament\StoreTournamentRequest;
use App\Http\Requests\Tournament\UpdateTournamentRequest;
use App\Models\Tournament;
use App\Services\RoundLabelFormatter;
use App\Services\TournamentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TournamentController extends Controller
{
    public function __construct(
        private readonly TournamentReadRepositoryInterface $tournamentReader,
        private readonly TournamentService $tournamentService,
    ) {}

    public function index(Request $request): View
    {
        $tournaments = $this->tournamentReader->listByOrganizer($request->user());

        return view('dashboard', [
            'tournaments' => $tournaments,
        ]);
    }

    public function create(): View
    {
        return view('tournaments.create', [
            'formats' => TournamentFormat::cases(),
            'seedingModes' => SeedingMode::cases(),
        ]);
    }

    public function store(StoreTournamentRequest $request): RedirectResponse
    {
        $tournament = $this->tournamentService->create($request->user(), $request->validated());

        return redirect()
            ->route('tournaments.show', $tournament)
            ->with('status', 'Turnamen berhasil dibuat. Silakan tambahkan peserta.');
    }

    public function show(Tournament $tournament, RoundLabelFormatter $roundLabels): View
    {
        Gate::authorize('update', $tournament);

        $details = $this->tournamentReader->findByIdWithDetails($tournament->id) ?? $tournament;
        $rounds = $details->matches->groupBy('round')->sortKeys();
        $totalRounds = (int) ($rounds->keys()->max() ?? 0);

        return view('tournaments.show', [
            'tournament' => $details,
            'rounds' => $rounds,
            'totalRounds' => $totalRounds,
            'roundLabels' => $roundLabels,
            'seedingModes' => SeedingMode::cases(),
        ]);
    }

    public function edit(Tournament $tournament): View
    {
        Gate::authorize('update', $tournament);

        return view('tournaments.edit', [
            'tournament' => $tournament,
            'seedingModes' => SeedingMode::cases(),
        ]);
    }

    public function update(UpdateTournamentRequest $request, Tournament $tournament): RedirectResponse
    {
        Gate::authorize('update', $tournament);

        $this->tournamentService->update($tournament, $request->validated());

        return redirect()
            ->route('tournaments.show', $tournament)
            ->with('status', 'Detail turnamen berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament): RedirectResponse
    {
        Gate::authorize('delete', $tournament);

        $this->tournamentService->delete($tournament);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Turnamen berhasil dihapus.');
    }
}
