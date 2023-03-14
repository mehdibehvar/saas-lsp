<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Laravel\Sanctum\PersonalAccessToken;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param \Illuminate\Http\Request $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (isset($_COOKIE['token'])) {
            if (!PersonalAccessToken::findToken($_COOKIE['token'])?->tokenable) {
                return route('auth.login.form');
            }
        }
        if (!$request->expectsJson()) {
            return route('auth.login.form');
        }
    }
}
