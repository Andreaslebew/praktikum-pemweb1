<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-600 flex items-center justify-center p-6 font-sans">
    <div class="w-full max-w-md">
        <div class="text-center mb-6 text-white">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-white/20 items-center justify-center text-2xl">🎓</div>
            <h1 class="mt-4 text-2xl font-bold">Login Aplikasi Mahasiswa</h1>
            <p class="mt-1 text-sm text-blue-100">Masuk untuk mengakses data mahasiswa</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            @if (session('success'))
                <div role="status" class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-lg px-4 py-2.5 border text-slate-800 focus:outline-none focus:ring-2
                            {{ $errors->has('email') ? 'border-red-500 bg-red-50 focus:ring-red-400' : 'border-slate-300 focus:ring-blue-500' }}">
                    @error('email')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg px-4 py-2.5 border text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 border-slate-300">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    Ingat Saya
                </label>

                <button type="submit"
                        class="w-full py-2.5 rounded-lg bg-blue-600 text-white font-semibold shadow-md hover:bg-blue-700 transition">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar sekarang</a>
            </p>
        </div>
    </div>
</body>
</html>