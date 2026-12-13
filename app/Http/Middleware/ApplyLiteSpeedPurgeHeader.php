<?php

namespace App\Http\Middleware;

use App\Services\LiteSpeedPurgeService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyLiteSpeedPurgeHeader
{
    public function __construct(private readonly LiteSpeedPurgeService $purgeService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $tags = $this->purgeService->consumeQueuedTags();

        if ($tags !== []) {
            $formatted = implode(',', array_map(fn (string $tag): string => "tag={$tag}", $tags));
            $response->headers->set('X-LiteSpeed-Purge', $formatted);
        }

        return $response;
    }
}
