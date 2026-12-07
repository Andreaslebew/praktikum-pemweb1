<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah user yang login memiliki salah satu role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Jika belum login, arahkan ke halaman login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Jika role user tidak termasuk dalam daftar role yang diizinkan, kirim HTTP 403
        if (! $request->user()->hasRole(...$roles)) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk role: ' . implode(', ', $roles));
        }

        return $next($request);
    }
}