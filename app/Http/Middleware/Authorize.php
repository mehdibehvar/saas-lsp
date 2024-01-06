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

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\General\Services\ResponseFactory\DeniedHandler;
use Illuminate\Auth\Middleware\Authorize as BaseAuthorize;

class Authorize extends BaseAuthorize
{
    public function handle($request, \Closure $next, $ability, ...$models)
    {
        /** @var AccessResponse $response */
        $response = $this->gate->inspect($ability, $this->getGateArguments($request, $models));
        if (!$response->denied()) {
            return $next($request);
        }

        return DeniedHandler::handle($request, $response);
    }
}
