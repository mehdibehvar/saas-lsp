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

namespace App\Core\User\Facades;

use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 *
 * @method static check($guard = null)
 * @method static user($guard = null)
 * @method static userId($guard = null)
 * @method static logout()
 * @method static can(array|string $permission, User $user = null, string $guard = null)
 * @method static hasRole(array|string $role)
 * @method static loginUsingId(int $id, bool $remember = false, string $guard = null): Authenticatable|bool
 * @method static findByMobileAndEmail(string $mobile, string $email): ?User
 * @method static find(int $keyword, array $with = []): ?User
 *
 * @see \App\Core\General\Services\User\UserService
 */
class UserService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'userService';
    }
}
