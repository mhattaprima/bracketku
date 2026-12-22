@extends('layouts.app')

@section('title', 'Jelajahi Turnamen')

@section('content')
    <section class="mb-10 rounded-3xl border border-slate-800 bg-gradient-to-br from-arena-900 via-arena-900 to-emerald-950/30 p-7 sm:p-10">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300 mb-4">
                Single Elimination &middot; Auto BYE
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                Buat &amp; Bagikan Bagan Turnamen dalam Hitungan Detik.
            </h1>
            <p class="mt-4 text-slate-300 text-base sm:text-lg">
                Cocok untuk turnamen MLBB, Valorant, futsal antarkelas, atau badminton. Pairing seimbang otomatis, update skor langsung melaju ke babak berikutnya.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('tournaments.create') }}" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400 transition">
                        Buat Turnamen Baru
                    </a>
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-200 font-semibold hover:border-slate-500 transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-emerald-500 text-slate-950 font-semibold hover:bg-emerald-400 transition">
                        Mulai Gratis sebagai Panitia
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-200 font-semibold hover:border-slate-500 transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-white">Turnamen Publik</h2>
                <p class="text-sm text-slate-400">Lihat bagan &amp; skor terbaru tanpa perlu login.</p>
            </div>

            <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-2">
                <input
                    type="text"
                    name="category"
                    value="{{ $selectedCategory }}"
                    placeholder="Kategori (Futsal, MLBB...)"
                    class="rounded-xl border border-slate-700 bg-arena-900 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                >
                <select
                    name="status"
                    class="rounded-xl border border-slate-700 bg-arena-900 px-3.5 py-2 text-sm text-white focus:border-emerald-500 focus:outline-none"
                >
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($selectedStatus === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold text-white transition cursor-pointer">
                    Filter
                </button>
            </form>
        </div>

        @if ($tournaments->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-700 bg-slate-900/40 p-12 text-center">
                <p class="text-slate-300 font-medium">Belum ada turnamen yang cocok.</p>
                <p class="text-sm text-slate-500 mt-1">Coba hapus filter atau buat turnamen pertamamu.</p>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tournaments as $tournament)
                    @php
                        $badgeClasses = match ($tournament->status->badgeColor()) {
                            'emerald' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
                            'amber' => 'border-amber-500/30 bg-amber-500/10 text-amber-300',
                            default => 'border-slate-600/50 bg-slate-700/40 text-slate-300',
                        };
                    @endphp
                    <a href="{{ route('public.tournaments.show', $tournament->slug) }}" class="group rounded-2xl border border-slate-800 bg-arena-900 p-5 hover:border-emerald-500/50 transition flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="rounded-lg bg-slate-800 px-2.5 py-1 text-xs font-semibold text-slate-300">
                                {{ $tournament->category }}
                            </span>
                            <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $badgeClasses }}">
                                {{ $tournament->status->label() }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-white group-hover:text-emerald-400 transition">
                            {{ $tournament->name }}
                        </h3>
                        <p class="text-sm text-slate-400 mt-1 line-clamp-2 flex-1">
                            {{ $tournament->description ?: 'Turnamen '.$tournament->format->label() }}
                        </p>

                        <div class="mt-4 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                            <span>{{ $tournament->participants_count }} tim</span>
                            @if ($tournament->winner)
                                <span class="text-amber-300 font-semibold">🏆 {{ $tournament->winner->name }}</span>
                            @else
                                <span>Oleh {{ $tournament->organizer->name }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $tournaments->withQueryString()->links() }}
            </div>
        @endif
    </section>
@endsection
