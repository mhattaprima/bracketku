<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Panitia - BracketKu</title>
</head>
<body>
    <main>
        <h1>Halo, {{ auth()->user()->name }}</h1>
        <p>Halaman manajemen turnamen akan dilengkapi pada tahap berikutnya.</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </main>
</body>
</html>
