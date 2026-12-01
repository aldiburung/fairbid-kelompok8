<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BukanAdmin
{
    private const MESSAGE = 'Fitur ini hanya untuk pengguna biasa. Akun admin tidak dapat menjual atau menawar.';

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->peran === 'ADMIN') {
            if ($request->expectsJson()) {
                return response()->json(['message' => self::MESSAGE], 403);
            }

            return redirect()->route('admin.verifikasi.index')->with('error', self::MESSAGE);
        }

        return $next($request);
    }
}
