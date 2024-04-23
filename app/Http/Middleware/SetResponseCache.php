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
     * @return \Illuminate\Http\JsonResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $cacheKey = 'request:' . $request->url() .
            ($request->user() ? '|user:' . $request->user()->getAuthIdentifier() : '');
        $hashedKey = md5($cacheKey);

        if (Cache::has($hashedKey)) {
            $serializedResponse = Cache::get($hashedKey);
            return response()->json(json_decode(unserialize($serializedResponse), true));
        }

        $response = $next($request);
        $serializedResponse = serialize($response->getContent());
        Cache::put($hashedKey, $serializedResponse, 300);

        return $response;
    }
}
