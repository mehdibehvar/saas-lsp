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

namespace App\Core\User\Http\Middlewares;

use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Entities\User;
use App\Core\User\Http\Responses\AccessTokenMiddlewareResponse;
use App\Core\User\Services\AccessTokenService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserAccessToken
{
    public function __construct(
        private readonly AccessTokenService $accessTokenService,
    ) {
    }

    public function handle(Request $request, \Closure $next)
    {
        $user = $this->getAuthenticatedUser();
        if (null === $user) {
            return $next($request);
        }

        $accessToken = PersonalAccessToken::findToken(
            AuthUtilities::getBearerToken($request)
        );

        if ($this->accessTokenService->isValid($accessToken, $user)) {
            return $next($request);
        }

        $this->accessTokenService->logout($user);

        return AccessTokenMiddlewareResponse::sessionExpiredResponse();
    }

    private function getAuthenticatedUser(): ?User
    {
        return Auth::guard(AuthConfig::$authGuard)->user();
    }
}
