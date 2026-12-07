<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
</head>
<body>
    <h2>Daftar Akun Baru</h2>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nama Lengkap:</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name') <div style="color:red;">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email') <div style="color:red;">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password">Password (Min 8 karakter):</label><br>
            <input type="password" name="password" id="password" required>
            @error('password') <div style="color:red;">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="password_confirmation">Konfirmasi Password:</label><br>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
</body>
</html>