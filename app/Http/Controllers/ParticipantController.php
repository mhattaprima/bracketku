<?php

namespace App\Http\Controllers;

use App\Http\Requests\Participant\StoreParticipantRequest;
use App\Http\Requests\Participant\UpdateParticipantRequest;
use App\Models\Participant;
use App\Models\Tournament;
use App\Services\ParticipantService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use InvalidArgumentException;

class ParticipantController extends Controller
{
    public function __construct(
        private readonly ParticipantService $participantService,
    ) {}

    public function store(StoreParticipantRequest $request, Tournament $tournament): RedirectResponse
    {
        Gate::authorize('manageParticipants', $tournament);

        try {
            $this->participantService->add($tournament, (string) $request->validated('name'));
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->withErrors(['participant_name' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Peserta berhasil ditambahkan.');
    }

    public function update(UpdateParticipantRequest $request, Tournament $tournament, Participant $participant): RedirectResponse
    {
        Gate::authorize('manageParticipants', $tournament);

        try {
            $this->participantService->rename($tournament, $participant, (string) $request->validated('name'));
        } catch (DomainException|InvalidArgumentException $e) {
            return back()->withErrors(['participant_name' => $e->getMessage()])->withInput();
        }

        return back()->with('status', 'Nama peserta berhasil diperbarui.');
    }

    public function destroy(Tournament $tournament, Participant $participant): RedirectResponse
    {
        Gate::authorize('manageParticipants', $tournament);

        try {
            $this->participantService->remove($tournament, $participant);
        } catch (DomainException $e) {
            return back()->withErrors(['participant' => $e->getMessage()]);
        }

        return back()->with('status', 'Peserta berhasil dihapus.');
    }

    public function shuffle(Tournament $tournament): RedirectResponse
    {
        Gate::authorize('manageParticipants', $tournament);

        try {
            $this->participantService->shuffleSeeds($tournament);
        } catch (DomainException $e) {
            return back()->withErrors(['participant' => $e->getMessage()]);
        }

        return back()->with('status', 'Urutan seed peserta berhasil diacak.');
    }
}
