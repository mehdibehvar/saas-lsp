<?php

namespace App\Http\Middleware;

use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\App;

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
        $routePrefix = $request->route()->getPrefix();

        if ($routePrefix && str_contains($routePrefix, 'api')) {
            abort(response()->json([
                'message' => 'You are not logged in.',
                'status' => 403,
            ], 403));
        }

        if (!$request->expectsJson()) {
            setcookie(AuthBasic::AuthTokenCookieName, '', time() - 3600, '/', get_cookie_domain(), App::isProduction());

            return route('auth.login.form');
        }
    }
}
