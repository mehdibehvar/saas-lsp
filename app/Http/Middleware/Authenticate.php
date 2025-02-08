<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Http\Middleware;

use App\Core\User\Http\Controllers\Authentication\AuthController;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param Request $request
     *
     * @return null|string
     */
    protected function redirectTo($request)
    {
        $routePrefix = $request->route()->getPrefix();

        if ($routePrefix && str_contains($routePrefix, 'api')) {
            abort(response()->json([
                'message' => trans('auth.not_logged_in'),
                'status'  => 403,
            ], 403));
        }

        if (!$request->expectsJson()) {
            Cookie::queue(AuthController::PANEL_AUTH_REFERER, $request->url(), time() + 3600);

            return route('auth.login.form');
        }
    }
}
