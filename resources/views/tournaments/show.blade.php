@extends('layouts.app')

@section('title', 'Kelola '.$tournament->name)

@section('content')
    <div class="mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">&larr; Dashboard</a>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="rounded-lg bg-slate-800 px-2.5 py-1 text-xs font-semibold text-slate-300">{{ $tournament->category }}</span>
                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-300">{{ $tournament->status->label() }}</span>
                <span class="text-xs text-slate-500">{{ $tournament->format->label() }}</span>
            </div>
            <h1 class="mt-1 text-2xl sm:text-3xl font-black text-white">{{ $tournament->name }}</h1>
        </div>

        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                data-copy-text="{{ route('public.tournaments.show', $tournament->slug) }}"
                class="px-4 py-2 rounded-xl border border-slate-700 bg-arena-900 hover:border-emerald-500/60 text-sm font-semibold text-slate-200 transition cursor-pointer"
            >
                <span data-copy-label>Salin Link Publik</span>
            </button>
            <a href="{{ route('public.tournaments.show', $tournament->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white transition">
                Lihat Publik &nearr;
            </a>
            <a href="{{ route('tournaments.edit', $tournament) }}" class="px-4 py-2 rounded-xl border border-slate-700 hover:border-slate-500 text-sm font-semibold text-slate-300 transition">
                Edit Info
            </a>
        </div>
    </div>

    @if ($tournament->winner)
        <div class="mb-6 rounded-2xl border border-amber-400/40 bg-gradient-to-r from-amber-500/15 to-emerald-500/10 p-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="text-3xl" aria-hidden="true">🏆</span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Turnamen Selesai — Juara</p>
                    <p class="text-xl font-black text-white">{{ $tournament->winner->name }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('tournaments.bracket.reset', $tournament) }}" onsubmit="return confirm('Reset bracket ke status Draft? Semua skor akan dihapus.');">
                @csrf
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-slate-600 text-xs font-semibold text-slate-200 hover:border-rose-400 hover:text-rose-300 transition cursor-pointer">
                    Reset Bracket
                </button>
            </form>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Left sidebar: Participants & Bracket controls --}}
        <aside class="lg:col-span-4 space-y-5">
            @if ($tournament->status->value === 'draft')
                <div class="rounded-2xl border border-emerald-500/40 bg-arena-900 p-5">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-300">Generate Bracket</h2>
                    <p class="text-xs text-slate-400 mt-1">
                        Minimal 2 tim (maks 32). Jika bukan kelipatan pangkat 2, slot <strong class="text-amber-300">BYE</strong> otomatis ditambahkan seimbang.
                    </p>

                    <form method="POST" action="{{ route('tournaments.bracket.generate', $tournament) }}" class="mt-4 space-y-3">
                        @csrf
                        <select name="seeding_mode" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none">
                            @foreach ($seedingModes as $mode)
                                <option value="{{ $mode->value }}" @selected($tournament->seeding_mode === $mode)>{{ $mode->label() }}</option>
                            @endforeach
                        </select>
                        <button
                            type="submit"
                            @disabled($tournament->participants->count() < 2)
                            class="w-full rounded-xl bg-emerald-500 hover:bg-emerald-400 disabled:bg-slate-700 disabled:text-slate-400 py-2.5 text-sm font-bold text-slate-950 transition cursor-pointer disabled:cursor-not-allowed"
                        >
                            Generate Bracket &amp; Mulai
                        </button>
                    </form>
                </div>
            @elseif ($tournament->status->value === 'ongoing')
                <div class="rounded-2xl border border-slate-800 bg-arena-900 p-5">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">Kontrol Turnamen</h2>
                    <p class="text-xs text-slate-400 mt-1">Klik tombol <strong>Input Skor</strong> pada kartu match berwarna hijau di bagan.</p>
                    <form method="POST" action="{{ route('tournaments.bracket.reset', $tournament) }}" class="mt-4" onsubmit="return confirm('Reset bracket ke status Draft? Semua skor akan dihapus.');">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 py-2 text-xs font-bold text-rose-300 transition cursor-pointer">
                            Reset Bracket ke Draft
                        </button>
                    </form>
                </div>
            @endif

            <div class="rounded-2xl border border-slate-800 bg-arena-900 p-5">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">
                        Peserta ({{ $tournament->participants->count() }}/32)
                    </h2>
                    @if ($tournament->status->value === 'draft' && $tournament->participants->count() >= 2)
                        <form method="POST" action="{{ route('tournaments.participants.shuffle', $tournament) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-amber-300 hover:underline cursor-pointer">
                                Acak Seed
                            </button>
                        </form>
                    @endif
                </div>

                @if ($tournament->status->value === 'draft')
                    <form method="POST" action="{{ route('tournaments.participants.store', $tournament) }}" class="flex gap-2 mb-3">
                        @csrf
                        <input
                            type="text"
                            name="name"
                            placeholder="Nama tim/peserta..."
                            required
                            class="flex-1 min-w-0 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                        >
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-sm font-bold text-slate-950 transition cursor-pointer">
                            +
                        </button>
                    </form>
                @endif

                @if ($tournament->participants->count() >= 4)
                    <input
                        type="search"
                        data-participant-filter
                        placeholder="Cari peserta..."
                        class="mb-3 w-full rounded-xl border border-slate-800 bg-slate-950 px-3 py-1.5 text-xs text-white placeholder-slate-500 focus:border-slate-600 focus:outline-none"
                    >
                @endif

                <ul class="space-y-2 max-h-96 overflow-y-auto pr-1">
                    @forelse ($tournament->participants as $participant)
                        <li data-participant-row data-participant-name="{{ $participant->name }}" class="rounded-xl border border-slate-800 bg-slate-950/70 px-3 py-2 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="text-xs font-bold text-slate-500 shrink-0">#{{ $participant->seed }}</span>
                                    <span class="truncate {{ $participant->is_eliminated ? 'text-slate-500 line-through' : 'text-slate-100' }}">{{ $participant->name }}</span>
                                </div>

                                @if ($tournament->status->value === 'draft')
                                    <div class="flex items-center gap-2 shrink-0">
                                        <details class="inline">
                                            <summary class="text-xs text-slate-400 hover:text-white cursor-pointer list-none">Ubah</summary>
                                            <form method="POST" action="{{ route('tournaments.participants.update', [$tournament, $participant]) }}" class="mt-2 flex gap-1.5">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $participant->name }}" required class="w-28 rounded-lg border border-slate-700 bg-slate-900 px-2 py-1 text-xs text-white">
                                                <button type="submit" class="rounded-lg bg-slate-700 hover:bg-slate-600 px-2 py-1 text-xs font-semibold text-white cursor-pointer">OK</button>
                                            </form>
                                        </details>
                                        <form method="POST" action="{{ route('tournaments.participants.destroy', [$tournament, $participant]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 cursor-pointer" title="Hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($tournament->winner_participant_id === $participant->id)
                                    <span class="text-[11px] font-bold text-amber-300">Juara</span>
                                @elseif ($participant->is_eliminated)
                                    <span class="text-[11px] text-rose-400">Gugur</span>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="text-xs text-slate-500 py-4 text-center">Belum ada peserta terdaftar.</li>
                    @endforelse
                </ul>
            </div>
        </aside>

        {{-- Right main area: Interactive bracket board --}}
        <section class="lg:col-span-8 rounded-3xl border border-slate-800 bg-arena-900/60 p-4 sm:p-6">
            <div class="flex items-center justify-between mb-4 px-1">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">Bagan Turnamen</h2>
                <span class="text-xs text-slate-500">{{ $tournament->matches->count() }} pertandingan</span>
            </div>

            <x-bracket-board
                :tournament="$tournament"
                :rounds="$rounds"
                :total-rounds="$totalRounds"
                :round-labels="$roundLabels"
                :editable="true"
            />
        </section>
    </div>

    {{-- AJAX Score Input Modal --}}
    <div id="score-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/70 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="score-modal-title">
        <div class="w-full max-w-md rounded-2xl border border-slate-700 bg-arena-900 p-6 shadow-2xl">
            <div class="flex items-center justify-between gap-2 mb-4">
                <h3 id="score-modal-title" class="text-lg font-bold text-white">Input Skor</h3>
                <button type="button" data-close-score-modal class="text-slate-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
            </div>

            <div id="score-modal-error" class="hidden mb-4 rounded-xl border border-rose-500/40 bg-rose-500/10 px-3.5 py-2.5 text-sm text-rose-200"></div>

            <form id="score-modal-form" method="POST" action="" class="space-y-4">
                @csrf

                <div class="flex items-center justify-between gap-4">
                    <label id="score-team1-label" for="score1-input" class="flex-1 text-sm font-semibold text-slate-200 truncate">Tim 1</label>
                    <input id="score1-input" name="score1" type="number" min="0" max="999" required class="w-24 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-center font-mono text-lg font-bold text-white focus:border-emerald-500 focus:outline-none">
                </div>

                <div class="flex items-center justify-between gap-4">
                    <label id="score-team2-label" for="score2-input" class="flex-1 text-sm font-semibold text-slate-200 truncate">Tim 2</label>
                    <input id="score2-input" name="score2" type="number" min="0" max="999" required class="w-24 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2 text-center font-mono text-lg font-bold text-white focus:border-emerald-500 focus:outline-none">
                </div>

                <p class="text-xs text-slate-500">Skor tidak boleh seri. Pemenang otomatis maju ke babak berikutnya.</p>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" data-close-score-modal class="px-4 py-2 rounded-xl border border-slate-700 text-sm font-semibold text-slate-300 hover:border-slate-500 transition cursor-pointer">
                        Batal
                    </button>
                    <button id="score-modal-submit" type="submit" class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-sm font-bold text-slate-950 transition cursor-pointer">
                        Simpan Skor
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
