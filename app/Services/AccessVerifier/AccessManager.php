<?php

namespace App\Services\AccessVerifier;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Verifiers\Api\ShieldManagementRoutes;
use App\Services\AccessVerifier\Verifiers\Api\GloballyRouteAccessor as ApiGloballyRouteAccessor;
use App\Services\AccessVerifier\Verifiers\UnverifiedEmailDenieder;
use App\Services\AccessVerifier\Verifiers\UnverifiedMobileDenieder;
use App\Services\AccessVerifier\Verifiers\Panel\OfficialAccessVerifier;
use App\Services\AccessVerifier\Verifiers\Panel\GloballyRouteAccessor as PanelGloballyRouteAccessor;
use App\Services\AccessVerifier\Verifiers\Panel\UserAccessVerifier;
use App\Services\AccessVerifier\Verifiers\RequestMethodAccessor;
use App\Services\AccessVerifier\Verifiers\GuestUserDenieder;
use Illuminate\Http\Request;

class AccessManager
{
    public function verify(Request $request): AccessResponse
    {
        if ($this->isRequestFromApi($request->route()->getPrefix())) {
            return $this->apiVerifier($request);
        }

        return $this->webVerifier($request);
    }

    private function webVerifier(Request $request): AccessResponse
    {
        $verifier = new PanelGloballyRouteAccessor;
        $verifier
            ->setNext(new GuestUserDenieder)
            ->setNext(new UnverifiedMobileDenieder)
            ->setNext(new UnverifiedEmailDenieder)
            ->setNext(new UserAccessVerifier)
            ->setNext(new OfficialAccessVerifier);

        return $verifier->verify($request);
    }

    private function apiVerifier(Request $request): AccessResponse
    {
        $verifier = new ShieldManagementRoutes;
        $verifier
            ->setNext(new RequestMethodAccessor)
            ->setNext(new ApiGloballyRouteAccessor)
            ->setNext(new GuestUserDenieder('auth:sanctum'));

        return $verifier->verify($request);
    }

    private function isRequestFromApi(string $routePrefix): bool
    {
        return $routePrefix && str_contains($routePrefix, 'api');
    }
}
