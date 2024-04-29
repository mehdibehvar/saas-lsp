<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Http\Middleware;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SetResponseCache
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\RedirectResponse|\Illuminate\Http\Response) $next
     *
     * @return Application|JsonResponse|Response|ResponseFactory
     */
    public function handle(Request $request, \Closure $next, int $ttl = 60, ?int $userId = null)
    {
        $cacheKey = 'request:' . $request->url() .
            ($userId ? '|user:' . $userId : '');
        $hashedKey = md5($cacheKey);

        if (Cache::has($hashedKey)) {
            $cachedResponse = Cache::get($hashedKey);
            if ($cachedResponse !== strip_tags($cachedResponse)) {
                return response($cachedResponse, 200)->header('Content-Type', 'text/html');
            }

            return response()->json(json_decode(unserialize($cachedResponse), true));
        }

        $response = $next($request);
        $content  = $response->getContent();
        if (json_validate($content)) {
            $content = serialize($content);
        }
        Cache::put($hashedKey, $content, $ttl);

        return $response;
    }
}
