<?php

namespace App\Http\Middleware;

use App\Core\Authentication\Http\Controllers\AuthController;
use App\Core\General\Services\Authentication\Contracts\AuthBasic;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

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
            Cookie::queue(AuthController::panelAuthReferer, $request->url(), time() + 3600);

            return route('auth.login.form');
        }
    }
}
