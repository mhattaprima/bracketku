@extends('layouts.app')

@section('title', 'Edit '.$tournament->name)

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('tournaments.show', $tournament) }}" class="text-sm text-slate-400 hover:text-white transition">&larr; Kembali ke Turnamen</a>

        <div class="mt-4 rounded-3xl border border-slate-800 bg-arena-900 p-6 sm:p-8">
            <h1 class="text-2xl font-black text-white">Edit Turnamen</h1>
            <p class="text-sm text-slate-400 mt-1">Mengubah nama turnamen akan memperbarui link publik secara otomatis.</p>

            <form method="POST" action="{{ route('tournaments.update', $tournament) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Turnamen</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $tournament->name) }}"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
                    >
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                        <input
                            id="category"
                            name="category"
                            type="text"
                            value="{{ old('category', $tournament->category) }}"
                            required
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-slate-300 mb-1.5">Tanggal Mulai</label>
                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ old('start_date', $tournament->start_date?->format('Y-m-d')) }}"
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="seeding_mode" class="block text-sm font-medium text-slate-300 mb-1.5">Mode Seeding Default</label>
                    <select id="seeding_mode" name="seeding_mode" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
                        @foreach ($seedingModes as $mode)
                            <option value="{{ $mode->value }}" @selected(old('seeding_mode', $tournament->seeding_mode->value) === $mode->value)>{{ $mode->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
                    >{{ old('description', $tournament->description) }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('tournaments.show', $tournament) }}" class="px-4 py-2.5 rounded-xl border border-slate-700 text-sm font-semibold text-slate-300 hover:border-slate-500 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-sm font-bold text-slate-950 transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-800 flex items-center justify-between gap-4">
                <p class="text-xs text-slate-500">Menghapus turnamen akan menghapus semua peserta dan bagan terkait.</p>
                <form method="POST" action="{{ route('tournaments.destroy', $tournament) }}" onsubmit="return confirm('Yakin ingin menghapus turnamen ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 text-xs font-bold text-rose-300 transition cursor-pointer">
                        Hapus Turnamen
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
