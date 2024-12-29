<?php

namespace App\Exceptions;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Helpers\ResponseBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Sentry\Laravel\Integration;

abstract class BaseException extends \Exception
{
    public function __construct(string $message = '', private array $errors = [])
    {
        parent::__construct($message, $this->statusCode()->value);
    }

    public function render($request)
    {
        if ($this->isApiV3($request)) {
            return $this->renderApiV3($request);
        }
        if ($this->isApi($request)) {
            return $this->renderApiV1($request);
        }

        return $this->renderWeb($request);
    }

    public function report(): void
    {
        if (app()->runningInConsole()) {
            Integration::captureUnhandledException($this);
            return;
        }

        dispatch(function (): void {
            Integration::captureUnhandledException($this);
        })->afterResponse();
    }

    abstract protected function statusCode(): HttpStatusCodeEnum;

    private function isApi(Request $request): bool
    {
        return $request->ajax() || $request->is('api/*');
    }

    private function isApiV3(Request $request): bool
    {
        return $request->routeIs('*.v3.*');
    }

    private function renderWeb(Request $request): RedirectResponse
    {
        return back()->withErrors(empty($this->errors) ? $this->message : $this->errors);
    }

    private function renderApiV1(Request $request): \Illuminate\Http\JsonResponse|AnonymousResourceCollection
    {
        return JsonResponse::error($this->message, $this->errors)->setStatusCode($this->code);
    }

    private function renderApiV3(Request $request): \Illuminate\Http\JsonResponse
    {
        $responder = new ResponseBuilder($request);

        return $responder
            ->setMessage($this->message)
            ->setStatusCode($this->code)
            ->setErrors($this->errors)
            ->build();
    }
}