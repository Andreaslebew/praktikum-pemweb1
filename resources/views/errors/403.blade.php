<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-rose-50 via-white to-slate-100 flex items-center justify-center p-6 font-sans">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <div class="mx-auto w-20 h-20 rounded-full bg-rose-100 flex items-center justify-center text-4xl">🔒</div>

        <p class="mt-6 text-sm font-semibold tracking-widest text-rose-500">ERROR 403</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-800">Akses Ditolak</h1>
        <p class="mt-3 text-slate-500">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>

        <div class="mt-8">
            <a href="{{ route('dashboard') }}"
                class="inline-block px-5 py-2.5 rounded-lg bg-blue-600 text-white font-medium shadow hover:bg-blue-700 transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>