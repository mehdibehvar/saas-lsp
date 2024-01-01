<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\AccessResponse;
use App\Core\General\Services\ResponseFactory\DeniedHandler;
use Closure;
use Illuminate\Auth\Middleware\Authorize as BaseAuthorize;

class Authorize extends BaseAuthorize
{
    public function handle($request, Closure $next, $ability, ...$models)
    {
        /** @var AccessResponse $response */
        $response = $this->gate->inspect($ability, $this->getGateArguments($request, $models));
        if (!$response->denied()) {
            return $next($request);
        }

        return DeniedHandler::handle($request, $response);
    }
}
