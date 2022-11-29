<?php

if (!function_exists('can')) {
    function can(string|array $permission, \Core\User\Entities\User $user = null, string $guard = null): bool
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

if (!function_exists('core_path')) {
    function core_path(string $name, string $path = '')
    {
        if (is_dir(app_path('Core/' . $name)) or is_file(app_path('Core/' . $name))) {
            return app_path('Core/' . $name) . ($path ? DIRECTORY_SEPARATOR . $path : $path);
        }

        return null;
    }
}
