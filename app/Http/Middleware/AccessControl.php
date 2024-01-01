<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\DeniedHandler;
use App\Services\AccessVerifier\AccessManager;
use Illuminate\Http\Request;
use Closure;

class AccessControl
{
    public function handle(Request $request, Closure $next)
    {
        $response = (new AccessManager)->verify($request);
        if (!$response->denied()) {
            return $next($request);
        }

        return DeniedHandler::handle($request, $response);
    }
}
