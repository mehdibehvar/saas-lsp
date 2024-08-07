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

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetAPIGuard
{
    public function handle(Request $request, \Closure $next)
    {
        if ($request->is('api/*') && !$request->is('api/v1/auth/*')) {
            Auth::shouldUse('api');
            // TODO remove this section after merge : https://github.com/laravel/sanctum/pull/532
            Auth::id();
        }

        return $next($request);
    }
}
