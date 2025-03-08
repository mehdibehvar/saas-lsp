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

use App\Collections\V3RouteControllerCollection;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\DTOs\V3RouteControllerDTO;
use App\Http\Middleware\RequestModifierMiddleware;
use Closure;
use Exception;
use Illuminate\Console\View\Components\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class V3RoutesAdaptor
{
    public static function createRoute(
        string $method,
        V3RouteControllerCollection $controllers,
        string $url,
        string $viewPath,
    ): \Illuminate\Routing\Route {
        return Route::{$method}($url, fn () => self::handleRequest($controllers, $viewPath));
    }

    /**
     * @throws Exception
     */
    private static function handleRequest(
        V3RouteControllerCollection $controllers,
        string $viewPath
    ): View|Factory {
        $result = [];

        foreach ($controllers as $controllerDTO) {
            $result[$controllerDTO->getResponseKey()] = self::processController($controllerDTO);
        }

        return WebResponse::view($viewPath, [
            'data' => $result,
        ]);
    }

    /**
     * @throws Exception
     */
    private static function processController(V3RouteControllerDTO $controllerDTO)
    {
        $method = $controllerDTO->getControllerMethod();
        $request = self::prepareRequest($controllerDTO);

        $controller = resolve($controllerDTO->getController());
        $responseData = self::executeController($controller, $method, $controllerDTO, $request);

        return self::processResponseData($responseData);
    }

    /**
     * @throws Exception
     */
    private static function prepareRequest(V3RouteControllerDTO $controllerDTO): Request
    {
        $v3Params = $controllerDTO->getV3Params();
        if ($v3Params === null || ! is_callable($v3Params)) {
            return self::createEmptyRequest();
        }

        $newParams = $v3Params();
        if (! is_array($newParams) || empty($newParams)) {
            return self::createEmptyRequest();
        }

        return Request::create(request()->url(), request()->method(), $newParams);
    }

    private static function executeController(
        $controller,
        string $method,
        V3RouteControllerDTO $controllerDTO,
        Request $request
    ) {
        return $controllerDTO->getControllerMethodArgs() instanceof Closure
            ? self::resolveControllerParameters($controller, $method, $controllerDTO,$request)
            : $controller->{$method}($request);
    }

    private static function processResponseData($responseData)
    {
        $data = $responseData->getData();

        if (isset($data->meta->pagination)) {
            $data->result = self::makePaginator($data->meta, collect($data->result));
        }

        return $data;
    }

    private static function resolveControllerParameters($controller, string $method, $controllerDTO,$request): mixed
    {
        $params = ($controllerDTO->getControllerMethodArgs())($request);

        return $controller->{$method}(...$params);
    }

    private static function makePaginator(object $pageData, Collection $data): LengthAwarePaginator
    {
        $total = $pageData->pagination->total;
        $perPage = $pageData->pagination->per_page;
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

    private static function createEmptyRequest(): Request
    {
        return Request::create(request()->url(), request()->method(), []);
    }
}
