<?php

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
        callable $v3Params = null
    ): \Illuminate\Routing\Route
    {
        return Route::{$method}($url, function () use ($v3Params, $controller, $controllerMethod, $viewPath) {
            return self::handleRequest($controller, $controllerMethod, $viewPath);
        })->middleware(self::getMiddleware($v3Params() ?? []));
    }

    private static function handleRequest(string $controller, string $controllerMethod, string $viewPath): View|Factory
    {
        $responseData = resolve($controller)->{$controllerMethod}(request());
        
        $data = $responseData->getData();
        if(isset($data->meta) && isset($data->meta->pagination)) {
            $data->result = self::makePaginator($data->meta, collect($data->result));
        }

        return WebResponse::view($viewPath, ['data' => $data]);
    }

    private static function getMiddleware(array $data): string
    {
        return RequestModifierMiddleware::class . ':' . str_replace(',', '|*|', json_encode($data));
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
            ['path' => request()->fullUrl()]
        );
    }
}
