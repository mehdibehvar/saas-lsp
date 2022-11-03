<?php

if (!function_exists('can')) {
    function can(string|array $permission, \Modules\User\Entities\User $user = null, string $guard = null): bool
    {
        if (!auth($guard)->check() and is_null($user)) {
            throw new InvalidArgumentException('User is not login');
        }
        if (!is_null($user)) {
            return in_array($permission, $user->permissions);
        }
        return in_array($permission, auth($guard)->user()->permissions);
    }
}
