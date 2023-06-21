<?php

namespace App\Http\Middleware;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Closure;

class Authorize extends \Illuminate\Auth\Middleware\Authorize
{
    public function handle($request, Closure $next, $ability, ...$models)
    {
        $response = $this->gate->inspect($ability, $this->getGateArguments($request, $models));
        if (! $response->denied()) {
            return $next($request);
        }

        $routePrefix = $request->route()->getPrefix();
        if (str_contains($routePrefix, 'api') || $request->ajax()) {
            return JsonResponse::forbidden($response->message() ?? 'شما دسترسی ندارید.');
        }

        if (method_exists($response, 'getRouteName') && $response->getRouteName()) {
            return WebResponse::redirectForbidden($response->getRouteName(), $response->message());
        }

        return abort(403, ($response->message() ?? ''));
    }
}
