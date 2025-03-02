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

namespace App\Utilities;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Http\Middleware\RequestModifierMiddleware;
use Illuminate\Console\View\Components\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class V3RoutesAdaptor
{
    public static function createRoute(
        string $method,
        string $url,
        string $controller,
        string $controllerMethod,
        string $viewPath,
        ?callable $v3Params = null
    ): \Illuminate\Routing\Route {
        return Route::{$method}($url, static function () use ($controller, $controllerMethod, $viewPath) {
            return self::handleRequest($controller, $controllerMethod, $viewPath);
        })->middleware(self::getMiddleware($v3Params() ?? []));
    }

    private static function handleRequest(string $controller, string $controllerMethod, string $viewPath): Factory|View
    {
        $r         = new \ReflectionMethod($controller, $controllerMethod);
        $params    = $r->getParameters();
        $route     = request()->route();
        $arguments = [];
        foreach ($params as $param) {
            if (\array_key_exists($param->getName(), $route->parameters())) {
                $arguments[$param->getName()] = $route->parameters()[$param->getName()];
            }
            if ('request' === $param->getName()) {
                $arguments['request'] = request();
            }
        }

        $responseData = resolve($controller)->{$controllerMethod}(...$arguments);

        $data = $responseData->getData();
        if (isset($data->meta, $data->meta->pagination)) {
            $data->result = self::makePaginator($data->meta, collect($data->result));
        }

        return WebResponse::view($viewPath, [
            'data' => $data,
        ]);
    }

    private static function getMiddleware(array $data): string
    {
        return RequestModifierMiddleware::class . ':' . str_replace(',', '|*|', json_encode($data));
    }

    private static function makePaginator(object $pageData, Collection $data): LengthAwarePaginator
    {
        $total       = $pageData->pagination->total;
        $perPage     = $pageData->pagination->per_page;
        $currentPage = $pageData->pagination->current_page;

        return new LengthAwarePaginator(
            $data,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->fullUrl(),
            ]
        );
    }
}
