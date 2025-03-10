<?php

namespace App\Services\MGControllersService;

use App\DTOs\V3RouteControllerDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use stdClass;

class ControllerExecutor
{
    public function __construct(
        private readonly Request $primaryRequest,
        private readonly V3RouteControllerDTO $controllerDTO,
    ) {
    }

    public function getResponse(): stdClass
    {
        return $this->processResponseData(
            $this->executeController()
        );
    }

    private function prepareRequest(): Request
    {
        $v3Params = $this->controllerDTO->getV3Params();
        $data = is_callable($v3Params) ? $v3Params($this->primaryRequest) : [];
        $data = is_array($data) ? $data : [];

        $request = Request::create(
            $this->primaryRequest->url(),
            $this->primaryRequest->method(),
            array_merge($this->primaryRequest->all(), $data)
        );
        app()->instance('request', $request);

        return $request;
    }

    private function executeController(): JsonResponse {
        $params = [];
        if (null !== $this->controllerDTO->getControllerMethodArgs()) {
            $params = $this->getControllerParameters();
        }
        $request = $this->prepareRequest();
        $params = $this->normalizeParams($params, $request);
        $controller = resolve($this->controllerDTO->getController());

        return $controller->{$this->controllerDTO->getControllerMethod()}(...$params);
    }

    private function processResponseData(object $responseData): stdClass
    {
        $data = $responseData->getData();

        if (isset($data->meta->pagination)) {
            $data->result = $this->makePaginator($data->meta, collect($data->result));
        }

        return $data;
    }

    private function getControllerParameters(): array
    {
        return ($this->controllerDTO->getControllerMethodArgs())($this->primaryRequest);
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

    private function normalizeParams(array $params, Request $request): array
    {
        if (empty($params)) {
            return [$request];
        }

        foreach ($params as $key => $param) {
            if ($param instanceof Request) {
                $params[$key] = $request;
            }
        }

        return $params;
    }
}
