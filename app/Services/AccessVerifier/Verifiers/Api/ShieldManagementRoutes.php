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

namespace App\Services\AccessVerifier\Verifiers\Api;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;

class ShieldManagementRoutes extends BaseVerifier
{
    public function __construct(
        private ?string $guard = null
    ) {
    }

    public function verify(Request $request): AccessResponse
    {
        if ($this->isManagementRoute($request->route()->getPrefix())
            && !EmployeePositionUtility::isUserAnOfficialUser(UserService::user($this->guard))
        ) {
            return AccessResponse::deny('شما دسترسی ندارید!');
        }

        return $this->next($request);
    }

    public function isManagementRoute(string $routePrefix): bool
    {
        return $routePrefix && str_contains($routePrefix, 'api/admin');
    }
}
