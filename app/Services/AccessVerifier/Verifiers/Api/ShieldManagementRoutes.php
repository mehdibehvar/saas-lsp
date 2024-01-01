<?php

namespace App\Services\AccessVerifier\Verifiers\Api;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class ShieldManagementRoutes extends BaseVerifier
{
    public function verify(Request $request): AccessResponse
    {
        if ($this->isManagementRoute($request->route()->getPrefix())) {
            return AccessResponse::deny('شما دسترسی ندارید!');
        }

        return $this->next($request);
    }

    public function isManagementRoute(string $routePrefix): bool
    {
        return $routePrefix && str_contains($routePrefix, 'api/admin');
    }
}
