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

if (!function_exists('dashboard')) {
    function dashboard($file = null, $data = [], $mergeData = [])
    {
        return view(sprintf("dashboard.%s", $file), $data, $mergeData);
    }
}

if (!function_exists('theme')) {
    function theme($file = null, $data = [], $mergeData = [])
    {
        return view(sprintf("front.%s", $file), $data, $mergeData);
    }
}
