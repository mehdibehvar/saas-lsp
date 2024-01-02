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

namespace App\Services\AccessVerifier\Verifiers\Panel;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Facades\UserService;
use App\Modules\HR\Shared\Utilities\EmployeePositionUtility;
use App\Services\AccessVerifier\Contracts\BaseVerifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class OfficialAccessVerifier extends BaseVerifier
{
    public function __construct(
        private ?string $guard = null
    ) {
    }

    public function verify(Request $request): AccessResponse
    {
        if (!$this->isUserAnOfficialUser()) {
            $redirectTo = setting('user_have_access_to_panel', false) ? 'dashboard' : client_url();

            return AccessResponse::deny('شما دسترسی ندارید!', $redirectTo);
        }

        return $this->next($request);
    }

    private function isUserAnOfficialUser(): bool
    {
        $user                 = UserService::user($this->guard);
        $isUserAnOfficialUser = Cache::get("user_{$user->id}_is_employee");
        if (null !== $isUserAnOfficialUser) {
            return $isUserAnOfficialUser;
        }

        $isUserAnOfficialUser = EmployeePositionUtility::isUserAnOfficialUser($user);
        $isUserAnOfficialUser && Cache::put(
            "user_{$user->id}_is_employee",
            true,
            now()->addHour()
        );

        return $isUserAnOfficialUser;
    }
}
