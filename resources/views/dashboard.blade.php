@extends('layouts.app')

@section('title', 'Dashboard Panitia')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-slate-400 mt-1">Semua turnamen yang kamu kelola tampil di sini.</p>
        </div>

        <a href="{{ route('tournaments.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 px-5 py-2.5 text-sm font-bold text-slate-950 transition">
            + Turnamen Baru
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3 mb-8">
        <div class="rounded-2xl border border-slate-800 bg-arena-900 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Turnamen</p>
            <p class="text-3xl font-black text-white mt-1">{{ $tournaments->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-arena-900 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Sedang Berlangsung</p>
            <p class="text-3xl font-black text-amber-400 mt-1">{{ $tournaments->where('status.value', 'ongoing')->count() }}</p>
        </div>
        <div class="rounded-2xl border border-slate-800 bg-arena-900 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selesai</p>
            <p class="text-3xl font-black text-emerald-400 mt-1">{{ $tournaments->where('status.value', 'completed')->count() }}</p>
        </div>
    </div>

    @if ($tournaments->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-700 bg-slate-900/40 p-12 text-center">
            <p class="text-slate-200 font-semibold">Kamu belum punya turnamen.</p>
            <p class="text-sm text-slate-400 mt-1">Klik tombol <strong>Turnamen Baru</strong> untuk mulai membuat bagan.</p>
        </div>
    @else
        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($tournaments as $tournament)
                <article class="rounded-2xl border border-slate-800 bg-arena-900 p-5 flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="rounded bg-slate-800 px-2 py-0.5 text-xs font-semibold text-slate-300">{{ $tournament->category }}</span>
                                <span class="text-xs text-slate-400">{{ $tournament->status->label() }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-white">{{ $tournament->name }}</h2>
                        </div>
                        <span class="text-xs font-semibold text-slate-400 bg-slate-800/80 rounded-lg px-2.5 py-1">
                            {{ $tournament->participants_count }} tim
                        </span>
                    </div>

                    @if ($tournament->winner)
                        <p class="text-sm text-amber-300 font-semibold">🏆 Juara: {{ $tournament->winner->name }}</p>
                    @endif

                    <div class="mt-auto flex flex-wrap gap-2 pt-3 border-t border-slate-800">
                        <a href="{{ route('tournaments.show', $tournament) }}" class="px-3.5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-xs font-bold text-slate-950 transition">
                            Kelola
                        </a>
                        <a href="{{ route('public.tournaments.show', $tournament->slug) }}" class="px-3.5 py-2 rounded-lg border border-slate-700 hover:border-slate-500 text-xs font-semibold text-slate-200 transition">
                            Halaman Publik
                        </a>
                        <a href="{{ route('tournaments.edit', $tournament) }}" class="px-3.5 py-2 rounded-lg border border-slate-700 hover:border-slate-500 text-xs font-semibold text-slate-300 transition">
                            Edit
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
