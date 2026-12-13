<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LiteSpeedCacheHeaders
{
    public function handle(Request $request, Closure $next, int $maxAge = 300, string $tag = 'general'): Response
    {
        $response = $next($request);

        $isCacheableMethod = in_array($request->getMethod(), ['GET', 'HEAD'], true);
        $hasFlash = $request->hasSession() && (
            $request->session()->has('status')
            || $request->session()->has('success')
            || $request->session()->has('error')
            || $request->session()->has('errors')
        );

        if (Auth::check() || ! $isCacheableMethod || $response->getStatusCode() !== 200 || $hasFlash) {
            $response->headers->set('X-LiteSpeed-Cache-Control', 'no-cache');
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');

            return $response;
        }

        $safeTag = preg_replace('/[^a-z0-9_-]/i', '', $tag) ?: 'general';
        $response->headers->set('X-LiteSpeed-Cache-Control', "public, max-age={$maxAge}");
        $response->headers->set('X-LiteSpeed-Tag', "page,module_{$safeTag}");

        return $response;
    }
}
