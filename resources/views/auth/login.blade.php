@extends('layouts.app')

@section('title', 'Masuk Panitia')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-slate-800 bg-arena-900 p-7 sm:p-8 shadow-2xl shadow-black/40">
        <h1 class="text-2xl font-black text-white">Masuk ke BracketKu</h1>
        <p class="mt-1 text-sm text-slate-400">Kelola turnamen, peserta, dan skor pertandinganmu.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-emerald-500 focus:outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-400 cursor-pointer">
                <input name="remember" type="checkbox" value="1" class="rounded border-slate-700 bg-slate-950 text-emerald-500 focus:ring-emerald-500">
                Ingat saya
            </label>

            <button type="submit" class="w-full rounded-xl bg-emerald-500 hover:bg-emerald-400 py-2.5 text-sm font-bold text-slate-950 transition cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-400">
            Belum punya akun panitia?
            <a href="{{ route('register') }}" class="text-emerald-400 font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>
@endsection
