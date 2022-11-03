<?php

if (!function_exists('can')) {
    function can(string|array $permission, string $guard = null): bool
    {
        if (!auth($guard)->check()) {
            throw new InvalidArgumentException('User is not login');
        }
        return in_array($permission, auth($guard)->user()->permissions);
    }
}
