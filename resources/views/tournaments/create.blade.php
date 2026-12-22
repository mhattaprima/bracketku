@extends('layouts.app')

@section('title', 'Buat Turnamen Baru')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('dashboard') }}" class="text-sm text-slate-400 hover:text-white transition">&larr; Kembali ke Dashboard</a>

        <div class="mt-4 rounded-3xl border border-slate-800 bg-arena-900 p-6 sm:p-8">
            <h1 class="text-2xl font-black text-white">Buat Turnamen Baru</h1>
            <p class="text-sm text-slate-400 mt-1">Atur info dasar terlebih dahulu, lalu tambahkan daftar peserta.</p>

            <form method="POST" action="{{ route('tournaments.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-1.5">Nama Turnamen</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Cup Futsal SMK 2026"
                        required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                    >
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-sm font-medium text-slate-300 mb-1.5">Kategori</label>
                        <input
                            id="category"
                            name="category"
                            type="text"
                            value="{{ old('category', 'Esports') }}"
                            placeholder="MLBB, Valorant, Futsal..."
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
                            value="{{ old('start_date') }}"
                            class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="format" class="block text-sm font-medium text-slate-300 mb-1.5">Format</label>
                        <select id="format" name="format" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
                            @foreach ($formats as $format)
                                <option value="{{ $format->value }}" @selected(old('format') === $format->value)>{{ $format->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="seeding_mode" class="block text-sm font-medium text-slate-300 mb-1.5">Mode Seeding</label>
                        <select id="seeding_mode" name="seeding_mode" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-emerald-500 focus:outline-none">
                            @foreach ($seedingModes as $mode)
                                <option value="{{ $mode->value }}" @selected(old('seeding_mode') === $mode->value)>{{ $mode->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-300 mb-1.5">Deskripsi (opsional)</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Catatan aturan singkat atau lokasi pertandingan..."
                        class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl border border-slate-700 text-sm font-semibold text-slate-300 hover:border-slate-500 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-sm font-bold text-slate-950 transition cursor-pointer">
                        Simpan Turnamen
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
