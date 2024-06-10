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

use App\Core\General\Services\ResponseFactory\DeniedHandler;
use App\Core\User\Services\Auth\AuthUtilities;
use App\Services\AccessVerifier\AccessManager;
use Illuminate\Http\Request;

class AccessControl
{
    public function handle(Request $request, \Closure $next)
    {
        AuthUtilities::authWithCookie($request);

        $response = (new AccessManager())->verify($request);
        if (!$response->denied()) {
            return $next($request);
        }

        return DeniedHandler::handle($request, $response);
    }
}
