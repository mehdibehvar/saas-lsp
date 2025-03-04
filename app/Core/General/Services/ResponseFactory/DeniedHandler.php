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

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Auth\Access\Response;
use Illuminate\Http\Request;

class DeniedHandler
{
    public static function handle(Request $request, Response $response)
    {
        if (self::wantsJson($request)) {
            return JsonResponse::forbidden($response->message() ?? 'شما دسترسی ندارید.');
        }

        $routeName = self::getRouteName($response);
        if (null !== $routeName) {
            return WebResponse::redirect($routeName)->withErrors($response->message());
        }

        return abort(403, $response->message() ?? '');
    }

    private static function getRouteName(Response $response): ?string
    {
        if (! method_exists($response, 'getRouteName')) {
            return null;
        }

        return $response->getRouteName();
    }

    private static function isApiRequest(Request $request): bool
    {
        $routePrefix = $request->route()->getPrefix();

        return str_contains($routePrefix, 'api');
    }

    private static function wantsJson(Request $request): bool
    {
        return self::isApiRequest($request)
            || $request->ajax()
            || $request->wantsJson()
            || $request->isMethod('POST')
            || $request->isMethod('DELETE')
            || $request->isMethod('PUT')
        ;
    }
}
