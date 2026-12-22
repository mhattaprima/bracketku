@props([
    'tournament',
    'rounds',
    'totalRounds',
    'roundLabels',
    'editable' => false,
])

@if ($rounds->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-700 bg-slate-900/50 p-10 text-center">
        <p class="text-slate-300 font-medium">Bagan turnamen belum dibuat.</p>
        <p class="text-sm text-slate-500 mt-1">
            @if ($editable)
                Tambahkan minimal 2 peserta lalu klik <strong>Generate Bracket</strong> untuk membuat bagan otomatis.
            @else
                Panitia belum meng-generate bagan pertandingan untuk turnamen ini.
            @endif
        </p>
    </div>
@else
    <div class="bracket-scroll">
        <div class="bracket-grid">
            @foreach ($rounds as $roundNumber => $roundMatches)
                @php
                    $label = $roundLabels->format((int) $roundNumber, (int) $totalRounds);
                    $hasNext = (int) $roundNumber < (int) $totalRounds;
                    $hasPrev = (int) $roundNumber > 1;
                @endphp
                <section class="bracket-round" aria-label="{{ $label }}">
                    <div class="mb-3 flex items-center justify-between px-1">
                        <h3 class="text-xs font-bold uppercase tracking-wider {{ $hasNext ? 'text-slate-400' : 'text-amber-400' }}">
                            {{ $label }}
                        </h3>
                        <span class="text-[11px] font-medium text-slate-500">{{ $roundMatches->count() }} match</span>
                    </div>

                    <div class="bracket-round-matches">
                        @foreach ($roundMatches as $match)
                            @php
                                $pairClass = $hasNext
                                    ? ($match->match_number % 2 === 1 ? 'pair-top' : 'pair-bottom')
                                    : '';
                                $p1 = $match->participant1;
                                $p2 = $match->participant2;
                                $p1Win = $match->winner_id !== null && $match->winner_id === $match->participant1_id;
                                $p2Win = $match->winner_id !== null && $match->winner_id === $match->participant2_id;
                                $canScore = $editable && $tournament->status->value === 'ongoing' && $match->isPlayable();
                            @endphp
                            <div class="bracket-match-wrapper {{ $hasNext ? 'has-next' : '' }} {{ $hasPrev ? 'has-prev' : '' }} {{ $pairClass }}">
                                <article class="bracket-card rounded-xl border {{ $canScore ? 'border-emerald-500/50 shadow-lg shadow-emerald-950/40' : 'border-slate-700/80' }} bg-arena-900 overflow-hidden">
                                    <div class="flex items-center justify-between px-3 py-1.5 bg-slate-800/70 border-b border-slate-700/60 text-[11px] text-slate-400">
                                        <span>Match #{{ $match->match_number }}</span>
                                        @if ($match->is_bye)
                                            <span class="rounded bg-amber-500/15 px-1.5 py-0.5 font-semibold text-amber-300">BYE</span>
                                        @elseif ($match->status->value === 'completed')
                                            <span class="rounded bg-emerald-500/15 px-1.5 py-0.5 font-semibold text-emerald-300">Selesai</span>
                                        @elseif ($match->status->value === 'ready')
                                            <span class="rounded bg-sky-500/15 px-1.5 py-0.5 font-semibold text-sky-300">Siap</span>
                                        @else
                                            <span class="rounded bg-slate-700/60 px-1.5 py-0.5 text-slate-400">Menunggu</span>
                                        @endif
                                    </div>

                                    <div class="divide-y divide-slate-800/90 text-sm">
                                        {{-- Slot 1 --}}
                                        <div class="flex items-center justify-between gap-2 px-3 py-2.5 {{ $p1Win ? 'bg-emerald-500/10 text-white font-semibold' : ($match->winner_id && ! $p1Win ? 'text-slate-500' : 'text-slate-200') }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                @if ($p1)
                                                    <span class="text-[10px] font-bold text-slate-400 bg-slate-800 rounded px-1.5 py-0.5 shrink-0">#{{ $p1->seed }}</span>
                                                    <span class="truncate">{{ $p1->name }}</span>
                                                @else
                                                    <span class="italic text-slate-500 text-xs">{{ $match->is_bye ? 'BYE' : 'TBD' }}</span>
                                                @endif
                                            </div>
                                            <span class="font-mono text-sm tabular-nums {{ $p1Win ? 'text-emerald-400 font-bold' : 'text-slate-400' }}">
                                                {{ $match->score1 !== null ? $match->score1 : ($match->is_bye ? '-' : '–') }}
                                            </span>
                                        </div>

                                        {{-- Slot 2 --}}
                                        <div class="flex items-center justify-between gap-2 px-3 py-2.5 {{ $p2Win ? 'bg-emerald-500/10 text-white font-semibold' : ($match->winner_id && ! $p2Win ? 'text-slate-500' : 'text-slate-200') }}">
                                            <div class="flex items-center gap-2 min-w-0">
                                                @if ($p2)
                                                    <span class="text-[10px] font-bold text-slate-400 bg-slate-800 rounded px-1.5 py-0.5 shrink-0">#{{ $p2->seed }}</span>
                                                    <span class="truncate">{{ $p2->name }}</span>
                                                @else
                                                    <span class="italic text-slate-500 text-xs">{{ $match->is_bye ? 'BYE' : 'TBD' }}</span>
                                                @endif
                                            </div>
                                            <span class="font-mono text-sm tabular-nums {{ $p2Win ? 'text-emerald-400 font-bold' : 'text-slate-400' }}">
                                                {{ $match->score2 !== null ? $match->score2 : ($match->is_bye ? '-' : '–') }}
                                            </span>
                                        </div>
                                    </div>

                                    @if ($canScore)
                                        <button
                                            type="button"
                                            data-open-score-modal
                                            data-action="{{ route('tournaments.matches.submit', [$tournament, $match]) }}"
                                            data-round-label="{{ $label }} #{{ $match->match_number }}"
                                            data-team1="{{ $p1->name }}"
                                            data-team2="{{ $p2->name }}"
                                            class="no-print w-full border-t border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20 py-2 text-xs font-semibold text-emerald-300 transition cursor-pointer"
                                        >
                                            Input Skor
                                        </button>
                                    @endif
                                </article>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
@endif
