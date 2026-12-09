<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Batasi route untuk peran tertentu.
 * Contoh: ->middleware('peran:admin,kasir')
 */
class PastikanPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        $user = $request->user();

        if ($user && $user->punyaPeran(...$peran)) {
            return $next($request);
        }

        $pesan = 'Akun kamu tidak punya akses ke halaman ini.';

        if ($request->expectsJson()) {
            return response()->json(['success' => false, 'message' => $pesan], 403);
        }

        abort(403, $pesan);
    }
}
