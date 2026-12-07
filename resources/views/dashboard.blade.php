<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800">
    @include('layouts.navbar')

    <main class="max-w-6xl mx-auto px-6 py-10">
        @if (session('success'))
            <div role="status" class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-8 shadow-lg">
            <p class="text-sm text-blue-100">Selamat datang kembali,</p>
            <h1 class="mt-1 text-3xl font-bold">{{ auth()->user()->name }}</h1>
            <p class="mt-3 text-blue-100">
                @if (auth()->user()->isAdmin())
                    Anda masuk sebagai <span class="font-semibold">Admin</span>. Anda dapat menambah, mengubah, dan menghapus data mahasiswa.
                @else
                    Anda masuk sebagai <span class="font-semibold">User</span>. Anda dapat melihat, membuka detail, dan mengunduh data mahasiswa.
                @endif
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-6 mt-8">
            <a href="{{ route('mahasiswa.index') }}"
                class="group bg-white rounded-2xl p-6 shadow hover:shadow-xl transition border-l-4 border-blue-500">
                <div class="text-3xl">📚</div>
                <h2 class="mt-3 text-xl font-bold group-hover:text-blue-600">Data Mahasiswa</h2>
                <p class="mt-1 text-sm text-slate-500">Lihat daftar, detail, dan unduh foto mahasiswa.</p>
            </a>

            <div class="bg-white rounded-2xl p-6 shadow border-l-4 {{ auth()->user()->isAdmin() ? 'border-red-500' : 'border-emerald-500' }}">
                <div class="text-3xl">{{ auth()->user()->isAdmin() ? '🛡️' : '👤' }}</div>
                <h2 class="mt-3 text-xl font-bold">Hak Akses Anda</h2>
                <p class="mt-1 text-sm text-slate-500">
                    {{ auth()->user()->isAdmin() ? 'Akses penuh: tambah, edit, hapus, detail, dan unduh.' : 'Akses terbatas: lihat, detail, dan unduh.' }}
                </p>
                <p class="mt-3 text-sm text-slate-600">Email: {{ auth()->user()->email }}</p>
            </div>
        </div>
    </main>
</body>
</html>