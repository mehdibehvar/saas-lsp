<?php

declare(strict_types=1);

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

namespace App\Utilities;

use App\Collections\V3RouteControllerCollection;
use App\Http\Middleware\RequestModifierMiddleware;
use App\Services\MGControllersService\ControllersViewRenderer;
use Illuminate\Support\Facades\Route;

class V3RoutesAdaptor
{
    public static function createRoute(
        string                      $method,
        V3RouteControllerCollection $controllers,
        string                      $url,
        string                      $viewPath,
    ): \Illuminate\Routing\Route {
        return Route::{$method}(
            $url,
            fn() => (
                new ControllersViewRenderer(
                    $method,
                    $url,
                    $viewPath,
                    $controllers
                )
            )->handle()
        );
    }
}
