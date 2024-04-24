<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SetResponseCache
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\JsonResponse|\Illuminate\Http\Response
     */
    public function handle(Request $request, Closure $next, int $userId = null, int $ttl = 60)
    {
        $cacheKey = 'request:' . $request->url() .
            ($userId ? '|user:' . $userId : '');
        $hashedKey = md5($cacheKey);

        if (Cache::has($hashedKey)) {
            $cachedResponse = Cache::get($hashedKey);
            if ($cachedResponse != strip_tags($cachedResponse)) {
                return response($cachedResponse, 200)->header('Content-Type', 'text/html');
            }
            return response()->json(json_decode(unserialize($cachedResponse), true));
        }

        $response = $next($request);
        $content = $response->getContent();
        if (json_validate($content)) {
            $content = serialize($content);
        }
        Cache::put($hashedKey, $content, $ttl);

        return $response;
    }
}
