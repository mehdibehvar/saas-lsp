<?php

namespace App\Core\User\Facades;

use App\Core\User\Entities\User;
use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 *
 * @method static user($guard = null)
 * @method static userId()
 * @method static logout()
 * @method static can(array|string $permission, User $user = null, string $guard = null)
 * @method static hasRole(string|array $role)
 * @method static loginUsingId(int $id, bool $remember = false, string $guard = null): Authenticatable|bool
 * @method static findByMobileAndEmail(string $mobile, string $email): ?User
 * @method static find(int $keyword, array $with = []): ?User
 * @method static findBySlug($slug, array $with = []): ?User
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
