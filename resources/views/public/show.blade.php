@extends('layouts.app')

@section('title', $tournament->name)

@section('content')
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="rounded-lg bg-slate-800 px-2.5 py-1 text-xs font-semibold text-slate-300">{{ $tournament->category }}</span>
                <span class="rounded-full border border-slate-700 bg-slate-800/70 px-2.5 py-0.5 text-xs font-semibold text-slate-200">{{ $tournament->status->label() }}</span>
                <span class="text-xs text-slate-500">{{ $tournament->format->label() }}</span>
                @if ($tournament->start_date)
                    <span class="text-xs text-slate-500">&middot; {{ $tournament->start_date->translatedFormat('d M Y') }}</span>
                @endif
            </div>
            <h1 class="text-2xl sm:text-4xl font-black tracking-tight text-white">{{ $tournament->name }}</h1>
            @if ($tournament->description)
                <p class="mt-2 text-slate-400 max-w-2xl">{{ $tournament->description }}</p>
            @endif
        </div>

        <div class="no-print flex flex-wrap gap-2.5">
            <button
                type="button"
                data-copy-text="{{ route('public.tournaments.show', $tournament->slug) }}"
                class="px-4 py-2 rounded-xl border border-slate-700 bg-arena-900 hover:border-emerald-500/60 text-sm font-semibold text-slate-200 transition cursor-pointer"
            >
                <span data-copy-label>Salin Link</span>
            </button>
            <button
                type="button"
                data-print-bracket
                class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white transition cursor-pointer"
            >
                Cetak Bagan
            </button>
            @auth
                @can('update', $tournament)
                    <a href="{{ route('tournaments.show', $tournament) }}" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-sm font-semibold text-slate-950 transition">
                        Kelola Turnamen
                    </a>
                @endcan
            @endauth
        </div>
    </div>

    @if ($tournament->winner)
        <div class="mb-6 rounded-2xl border border-amber-400/40 bg-gradient-to-r from-amber-500/15 to-emerald-500/10 p-5 flex items-center gap-4">
            <span class="text-3xl" aria-hidden="true">🏆</span>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Juara Turnamen</p>
                <p class="text-xl font-black text-white">{{ $tournament->winner->name }}</p>
            </div>
        </div>
    @endif

    <section class="rounded-3xl border border-slate-800 bg-arena-900/60 p-4 sm:p-6 mb-8">
        <div class="flex items-center justify-between mb-4 px-1">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">Bagan Pertandingan</h2>
            <span class="text-xs text-slate-500">Geser ke samping di layar kecil</span>
        </div>

        <x-bracket-board
            :tournament="$tournament"
            :rounds="$rounds"
            :total-rounds="$totalRounds"
            :round-labels="$roundLabels"
            :editable="false"
        />
    </section>

    <section class="rounded-2xl border border-slate-800 bg-arena-900/70 p-5">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-3">
            Daftar Peserta ({{ $tournament->participants->count() }})
        </h2>
        <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($tournament->participants as $participant)
                <div class="flex items-center justify-between rounded-xl border border-slate-800 bg-slate-950/60 px-3 py-2 text-sm">
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs font-bold text-slate-500">#{{ $participant->seed }}</span>
                        <span class="truncate {{ $participant->is_eliminated ? 'text-slate-500 line-through' : 'text-slate-100 font-medium' }}">
                            {{ $participant->name }}
                        </span>
                    </span>
                    @if ($tournament->winner_participant_id === $participant->id)
                        <span class="text-xs text-amber-300 font-bold">Juara</span>
                    @elseif ($participant->is_eliminated)
                        <span class="text-[11px] text-rose-400">Gugur</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endsection
