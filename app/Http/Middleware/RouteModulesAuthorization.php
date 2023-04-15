<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RouteModulesAuthorization
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse) $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $uriParams = explode('/', $request->getRequestUri());
        foreach ($uriParams as $param) {
            $platform = modules($param);
            if ($platform) {
                if (!$platform->is_active) {
                    abort(403);
                }
            }
        }

        return $next($request);
    }
}
