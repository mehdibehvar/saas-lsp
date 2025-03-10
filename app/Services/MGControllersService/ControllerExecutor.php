<?php

namespace App\Services\MGControllersService;

use App\DTOs\V3RouteControllerDTO;
use App\Http\Controllers\BaseAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use stdClass;

class ControllerExecutor
{
    public function __construct(
        private readonly V3RouteControllerDTO $controllerDTO,
        private readonly string $url,
        private readonly string $method,
    ) {
    }

    public function getResponse(): stdClass
    {
        $request = $this->prepareRequest();
        app()->instance('request', $request);

        $responseData = $this->executeController($request);

        return $this->processResponseData($responseData);
    }

    private function prepareRequest(): Request
    {
        $v3Params = $this->controllerDTO->getV3Params();
        $data = is_callable($v3Params) ? $v3Params() : [];

        return Request::create(
            $this->url,
            $this->method,
            is_array($data) ? $data : []
        );
    }

    private function executeController(
        Request $request
    ): JsonResponse {
        $controller = resolve($this->controllerDTO->getController());
        if (null !== $this->controllerDTO->getControllerMethodArgs()) {
            return $this->resolveControllerParameters($controller, $request);
        }

        return $controller->{$this->controllerDTO->getControllerMethod()}($request);
    }

    private function processResponseData(object $responseData): stdClass
    {
        $data = $responseData->getData();

        if (isset($data->meta->pagination)) {
            $data->result = $this->makePaginator($data->meta, collect($data->result));
        }

        return $data;
    }

    private function resolveControllerParameters(
        BaseAPIController $controller,
        Request $request
    ): mixed {
        $params = ($this->controllerDTO->getControllerMethodArgs())($request);

        return $controller->{$this->controllerDTO->getControllerMethod()}(...$params);
    }

    private function makePaginator(object $pageData, Collection $data): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            $data,
            $pageData->pagination->total,
            $pageData->pagination->per_page,
            $pageData->pagination->current_page,
            ['path' => request()->fullUrl()]
        );
    }

    public function getResponseKey(): string
    {
        $formattedControllerName = str_replace(
            ['Controller', 'API', 'Api'],
            '',
            class_basename($this->controllerDTO->getController())
        );

        return "{$formattedControllerName}" . ucfirst($this->controllerDTO->getControllerMethod()) . "Data";
    }
}
