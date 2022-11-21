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

if (!function_exists('front_view')) {
    function front_view($view = null, $data = [], $mergeData = [])
    {
        return view(sprintf("front.%s.%s", config('theme.front'), $view), $data, $mergeData);
    }
}

if (!function_exists('front_asset_url')) {
    function front_asset_url($path, $secure = null)
    {
        return asset(sprintf("front/%s/%s", config('theme.front'), $path), $secure);
    }
}

if (!function_exists('site_url')) {
    function site_url(string $uri)
    {
        return url($uri);
    }
}

if (!function_exists('app_view')) {
    function app_view($view = null, $data = [], $mergeData = [])
    {
        return view(sprintf("app.%s.%s", config('theme.app'), $view), $data, $mergeData);
    }
}

if (!function_exists('app_asset_url')) {
    function app_asset_url($path, $secure = null)
    {
        return asset(sprintf("app/%s/%s", config('theme.app'), $path), $secure);
    }
}

if (!function_exists('app_url')) {
    function app_url(string $uri)
    {
        return url(sprintf("%s/%s", 'app', $uri));
    }
}
