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

use App\Core\ActionLog\Utilities\ParseUserAgent;
use App\Core\User\Repositories\UserLastActivityLogRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class AppMiddleware
{
    public function __construct(
        private UserLastActivityLogRepository $repository
    ) {
    }

    public function handle(Request $request, \Closure $next)
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($request->user()) {
            $userId     = $request->user()->id;
            $tokenId    = $request->user()->currentAccessToken()->id;
            $ip         = $request->ip();
            $appVersion = $request->header('LSPAPP_VERSION') ?? $request->header('LSPAPP_SDK_VERSION');

            Cache::remember(
                $this->getKey($userId, $tokenId, $ip, $appVersion),
                now()->addDay(),
                fn () => $this->repository->createIfNotExist([
                    'user_id'     => $request->user()->id,
                    'token_id'    => $request->user()->currentAccessToken()->id,
                    'ip'          => $request->ip(),
                    'app_version' => $request->headers->get('LSPAPP_VERSION') ?? $request->headers->get('LSPAPP_SDK_VERSION'),
                ], [
                    'user_agent' => ParseUserAgent::fromRequest($request),
                ])
            );
        }
    }

    private function getKey(...$args): string
    {
        return implode('-', $args);
    }
}
