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

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Exceptions\ClientApiKeyAuthorizationException;
use App\Services\ClientApiKeyService;
use Illuminate\Http\Request;

class ClientApiKeyAuthorization
{
    private const ERROR_EXPIRED_JWT = 'Expired jwt token';

    /**
     * Constructor.
     */
    public function __construct(
        public ClientApiKeyService $clientApiKeyService
    ) {
    }

    public function handle(Request $request, \Closure $next)
    {
        try {
            $request = $this->clientApiKeyService->setJwtHeaders($request);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity(msg: self::ERROR_EXPIRED_JWT);
        }

        if ($request->routeIs('*.api.client.v3.*') && !$this->clientApiKeyService->hasValidApiKey(request: $request)) {
            throw ClientApiKeyAuthorizationException::invalidApiKey();
        }

        if (!$request->routeIs('*.api.client.v3.*') && $this->clientApiKeyService->isRequestFromApp(request: $request)) {
            return $next($request);
        }

        return $next($request);
    }
}
