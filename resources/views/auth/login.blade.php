<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Panitia - BracketKu</title>
</head>
<body>
    <main>
        <h1>Masuk ke BracketKu</h1>

        @if ($errors->any())
            <div role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>

            <div>
                <label>
                    <input name="remember" type="checkbox" value="1">
                    Ingat saya
                </label>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <p>Belum punya akun panitia? <a href="{{ route('register') }}">Daftar di sini</a></p>
    </main>
</body>
</html>
