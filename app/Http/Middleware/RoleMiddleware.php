<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Izinkan request hanya jika role user termasuk dalam $roles.
     * Contoh pemakaian di route: role:admin  atau  role:admin,registration
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Belum login
        if (! auth()->check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Sudah login tapi role tidak diizinkan
        if (! in_array(auth()->user()->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        return $next($request);
    }
}