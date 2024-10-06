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
use App\Core\User\Services\AccessTokenService;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserAccessToken
{
    public function __construct(
        private readonly AccessTokenService $accessTokenService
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

        if ($this->accessTokenIsValid($accessToken, $user)) {
            return $next($request);
        }

        $this->accessTokenService->logout($user);

        return $this->sessionExpiredResponse();
    }

    private function accessTokenIsValid(?PersonalAccessToken $accessToken, User $user): bool
    {
        if (null === $accessToken) {
            return false;
        }

        if (null !== $accessToken->logout_at) {
            return false;
        }

        if ($this->isAccessTokenExpired($accessToken)) {
            return false;
        }

        return $this->isAccessTokenBelongsToUser($accessToken, $user);
    }

    private function sessionExpiredResponse(): JsonResponse|RedirectResponse
    {
        if (AuthUtilities::hasWebRoute()) {
            return redirect()->route('auth.login.form');
        }

        return response()
            ->json(
                [
                    'message' => trans('user::error-messages.expired_user_session'),
                ],
                401
            )
        ;
    }

    private function getAuthenticatedUser(): ?User
    {
        return Auth::guard(AuthConfig::$authGuard)->user();
    }

    private function isAccessTokenExpired(PersonalAccessToken $accessToken): bool
    {
        return null !== $accessToken->expires_at && $accessToken->expires_at->isPast();
    }

    private function isAccessTokenBelongsToUser(PersonalAccessToken $accessToken, User $user): bool
    {
        return $accessToken->tokenable_type === $user->getMorphClass()
            && $accessToken->tokenable_id   === $user->id
            && $accessToken->name           === config('sanctum.token_name');
    }
}
