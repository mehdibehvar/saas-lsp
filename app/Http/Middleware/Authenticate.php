<?php

namespace App\Http\Middleware;

use App\Core\Authentication\Service\AuthStore;
use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param Request $request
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
            \app(AuthStore::class)->forget();

            return route('auth.login.form');
        }
    }
}
