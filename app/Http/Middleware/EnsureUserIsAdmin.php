<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware otorisasi: hanya admin yang boleh melanjutkan request.
 *
 * Didaftarkan dengan alias "admin" di bootstrap/app.php lalu dipakai pada
 * route master data dan aksi pengelolaan barang.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            $request->user()?->isAdmin() === true,
            403,
            'Halaman ini hanya dapat diakses oleh admin.',
        );

        return $next($request);
    }
}
