<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
    <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role Anda: <strong>{{ strtoupper(auth()->user()->role) }}</strong></p>

    <nav>
        <a href="/mahasiswa">Lihat Data Mahasiswa</a>

        @if (auth()->user()->isAdmin())
            | <a href="/mahasiswa/create">Tambah Mahasiswa (Admin)</a>
        @endif
    </nav>

    <form action="{{ route('logout') }}" method="POST" style="margin-top: 16px;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>