<?php

namespace App\Core\Access\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Class UserService.
 *
 * @method static roles(string $nameEn = null, string $nameFa = null, array $permissions = [])
 * @method static redirectToForbiddenPageIfDoesNotHaveTheRole(string|array $role, $userGuard = null): void
 * @method static can(array $abilities, $userGuard = null)
 * @method static hasRole(string|array $role, $userGuard = null)
 * @method static permissions(string $nameEn = null, string $nameFa = null)
 *
 * @see \App\Services\Access\AccessService
 */
class AccessService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'accessService';
    }
}
