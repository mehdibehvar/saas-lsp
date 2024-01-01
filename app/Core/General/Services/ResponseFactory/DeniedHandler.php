<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\Request;

class DeniedHandler
{
    public static function handle(Request $request, AccessResponse $response)
    {
        $routePrefix = $request->route()->getPrefix();
        if (str_contains($routePrefix, 'api') || $request->ajax()) {
            return JsonResponse::forbidden($response->message() ?? 'شما دسترسی ندارید.');
        }

        if (method_exists($response, 'getRouteName') && null !== $response->getRouteName()) {
            return WebResponse::redirectForbidden($response->getRouteName(), $response->message());
        }

        return abort(403, $response->message() ?? '');
    }
}
