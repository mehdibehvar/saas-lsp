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

namespace App\Core\User\Policies;

use App\Core\Access\Enums\RoleLevel;
use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\User\Contracts\Policy;
use App\Core\User\Entities\User;
use App\Models\Contracts\BaseModelContract;
use Illuminate\Support\Facades\Cache;

class UserPolicy extends Policy
{
    protected string $module = 'user';

    private const CON_NOT_LOGIN_AS_ANOTHER = 'شما نمی توانید به عنوان شخص دیگری وارد شوید.';

    public function viewAny(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function getForSelect(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Reader, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function view(User $user, BaseModelContract $entity): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function create(User $user): AccessResponse
    {
        return has_min_access(RoleLevel::Editor, $this->module, $user)
            ? AccessResponse::allow() : AccessResponse::deny(self::forbiddenMessage);
    }

    public function loginAsAnother(User $user): AccessResponse
    {
        if (! has_min_access(RoleLevel::Manager, 'user', $user)) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }

        $userId = substr(
            request()->getRequestUri(),
            strpos(request()->getRequestUri(), "=") + 1
        );
        if (!is_numeric($userId)) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }

        $user = User::find($userId);
        if (is_null($user)) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }

        if ($user->hasPosition('platform_owner')) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }

        return AccessResponse::allow();
    }

    public function loginAsYourself(User $user): AccessResponse
    {
        $yourself = User::query()->find(
            Cache::get(config('user.main_user_id'))
        );
        if (null === $yourself) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }
        if (! has_min_access(RoleLevel::Manager, 'user', $yourself)) {
            AccessResponse::deny(self::CON_NOT_LOGIN_AS_ANOTHER);
        }

        return AccessResponse::allow();
    }
}
