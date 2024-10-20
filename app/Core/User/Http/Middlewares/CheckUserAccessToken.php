<?php

namespace App\Core\User\Http\Middlewares;

use App\Core\User\Entities\PersonalAccessToken;
use App\Core\User\Entities\User;
use App\Core\User\Http\Responses\AccessTokenMiddlewareResponse;
use App\Core\User\Services\AccessTokenService;
use App\Core\User\Services\Auth\Contracts\AuthConfig;
use App\Core\User\Services\TokenValidatorService;
use App\Core\User\Services\ResponseService;
use App\Core\User\Services\Auth\AuthUtilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserAccessToken
{
    public function __construct(
        private readonly AccessTokenService    $accessTokenService,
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
