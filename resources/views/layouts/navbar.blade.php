<nav class="bg-white shadow-sm sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('dashboard') }}" class="font-bold text-lg text-blue-700">🎓 Data Mahasiswa</a>

        <div class="flex items-center gap-5">
            <a href="{{ route('dashboard') }}" class="font-medium text-slate-600 hover:text-blue-600">Dashboard</a>
            <a href="{{ route('mahasiswa.index') }}" class="font-medium text-slate-600 hover:text-blue-600">Data Mahasiswa</a>

            <div class="flex items-center gap-2 pl-5 border-l border-slate-200">
                <span class="hidden sm:inline text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>

                @if (auth()->user()->isAdmin())
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 ring-1 ring-red-200">ADMIN</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200">USER</span>
                @endif
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-700 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>