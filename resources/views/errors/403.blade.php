<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 - Akses Ditolak</title>
</head>
<body>
    <h1>403 | Akses Ditolak</h1>
    <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}</p>
    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
</body>
</html>