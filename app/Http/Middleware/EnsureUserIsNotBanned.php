<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsNotBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->isCurrentlyBanned()) {
            $message = $user->banned_until !== null
                ? 'Akun Anda diblokir sementara hingga '.$user->banned_until->translatedFormat('d M Y H:i').' WIB.'
                : 'Akun Anda sedang diblokir oleh moderator dan tidak dapat melakukan aksi ini.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
