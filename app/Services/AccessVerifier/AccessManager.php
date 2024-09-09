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

namespace App\Services\AccessVerifier;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Verifiers\Api\GloballyRouteAccessor as ApiGloballyRouteAccessor;
use App\Services\AccessVerifier\Verifiers\Api\ShieldManagementRoutes;
use App\Services\AccessVerifier\Verifiers\GuestUserDenieder;
use App\Services\AccessVerifier\Verifiers\OnboardingDenieder;
use App\Services\AccessVerifier\Verifiers\Panel\GloballyRouteAccessor as PanelGloballyRouteAccessor;
use App\Services\AccessVerifier\Verifiers\Panel\OfficialAccessVerifier;
use App\Services\AccessVerifier\Verifiers\Panel\UserAccessVerifier;
use App\Services\AccessVerifier\Verifiers\RequestMethodAccessor;
use App\Services\AccessVerifier\Verifiers\UnverifiedEmailDenieder;
use App\Services\AccessVerifier\Verifiers\UnverifiedMobileDenieder;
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
        $verifier = new PanelGloballyRouteAccessor();
        $verifier
            ->setNext(new GuestUserDenieder())
            ->setNext(new OnboardingDenieder())
            // ->setNext(new UnverifiedMobileDenieder())
            // ->setNext(new UnverifiedEmailDenieder())
            ->setNext(new UserAccessVerifier())
            ->setNext(new OfficialAccessVerifier())
        ;

        return $verifier->verify($request);
    }

    private function apiVerifier(Request $request): AccessResponse
    {
        $verifier = new ShieldManagementRoutes('sanctum');
        $verifier
            ->setNext(new RequestMethodAccessor())
            ->setNext(new ApiGloballyRouteAccessor())
            ->setNext(new GuestUserDenieder('sanctum'))
        ;

        return $verifier->verify($request);
    }

    private function isRequestFromApi(?string $routePrefix): bool
    {
        return $routePrefix && str_contains($routePrefix, 'api');
    }
}
