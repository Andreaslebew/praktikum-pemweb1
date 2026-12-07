<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-600 flex items-center justify-center p-6 font-sans">
    <div class="w-full max-w-md">
        <div class="text-center mb-6 text-white">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-white/20 items-center justify-center text-2xl">✨</div>
            <h1 class="mt-4 text-2xl font-bold">Buat Akun Baru</h1>
            <p class="mt-1 text-sm text-teal-50">Daftar untuk mulai menggunakan aplikasi</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="w-full rounded-lg px-4 py-2.5 border text-slate-800 focus:outline-none focus:ring-2
                            {{ $errors->has('name') ? 'border-red-500 bg-red-50 focus:ring-red-400' : 'border-slate-300 focus:ring-teal-500' }}">
                    @error('name')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="w-full rounded-lg px-4 py-2.5 border text-slate-800 focus:outline-none focus:ring-2
                            {{ $errors->has('email') ? 'border-red-500 bg-red-50 focus:ring-red-400' : 'border-slate-300 focus:ring-teal-500' }}">
                    @error('email')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-lg px-4 py-2.5 border text-slate-800 focus:outline-none focus:ring-2
                            {{ $errors->has('password') ? 'border-red-500 bg-red-50 focus:ring-red-400' : 'border-slate-300 focus:ring-teal-500' }}">
                    <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
                    @error('password')
                        <p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full rounded-lg px-4 py-2.5 border border-slate-300 text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-500">
                </div>

                <button type="submit"
                        class="w-full py-2.5 rounded-lg bg-teal-600 text-white font-semibold shadow-md hover:bg-teal-700 transition">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:underline">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>