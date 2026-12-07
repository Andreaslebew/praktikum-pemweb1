<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
</head>
<body>
    <h2>Login Aplikasi Mahasiswa</h2>

    @if (session('success'))
        <div style="color:green;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <div style="color:red;">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password">Password:</label><br>
            <input type="password" name="password" id="password" required>
        </div>

        <div>
            <label>
                <input type="checkbox" name="remember"> Ingat Saya
            </label>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
</body>
</html>