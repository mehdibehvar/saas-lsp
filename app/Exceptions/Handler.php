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

namespace App\Exceptions;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Helpers\ResponseBuilder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response as ResponseAlias;
use Sentry\Laravel\Integration;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        ValidateException::class,
        HttpResponseException::class,
        LSPInvalidData::class,
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(static function (Throwable $exception): void {
            if (app()->runningInConsole()) {
                Integration::captureUnhandledException($exception);
            } else {
                dispatch(static function () use ($exception): void {
                    Integration::captureUnhandledException($exception);
                })->afterResponse();
            }
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param Request $request
     * @param Throwable $e
     * @return HttpJsonResponse|ResponseAlias
     * @throws Throwable
     */
    public function render($request, Throwable $e): ResponseAlias|HttpJsonResponse
    {
        if ($request->is('api/*')) {
            return $this->handleApiException($request, $e);
        }

        return parent::render($request, $e);
    }

    /**
     * Handle API exceptions.
     */
    protected function handleApiException(Request $request, Throwable $exception): HttpJsonResponse
    {
        $debugInfo       = config('app.debug') ? [$exception->getMessage(), $exception->getTrace()] : [];

        if ($exception instanceof LSPInvalidData) {
            return $this->handleLSPInvalidDataException($request, $exception);
        }

        if ($exception instanceof ValidateException) {
            return $this->handleValidateException($request, $exception);
        }

        if ($exception instanceof ModelNotFoundException) {
            return $this->handleModelNotFoundException($request);
        }

        if ($exception instanceof NotFoundHttpException) {
            return $this->handleHttpNotFoundException($request);
        }

        if ($exception instanceof HttpResponseException) {
            return $this->handleHttpResponseException($request, $exception);
        }

        return $this->handleGenericException($request, $exception, $debugInfo);
    }

    protected function handleLSPInvalidDataException($request, LSPInvalidData $exception):
    HttpJsonResponse|AnonymousResourceCollection|RedirectResponse
    {
        if ($request->ajax() || $request->is('api/*')) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return back()->withErrors($exception->getMessage());
    }

    protected function handleValidateException($request, ValidateException $exception)
    {
        if ($request->ajax() || $request->is('api/*')) {
            $response = $request->is('api/*/v3/*') ? resolve(ResponseBuilder::class) : new JsonResponse();
            $response->setStatus($exception->getStatusCode());

            return $response->setError($exception->firstError());
        }

        return back()->withErrors($exception->getErrors());
    }

    protected function handleModelNotFoundException($request)
    {
        $message = 'آیتم مورد نظر یافت نشد!';
        if ($request->is('api/*/v3/*')) {
            return resolve(ResponseBuilder::class)->notFound($message);
        }

        return JsonResponse::notFound($message);
    }

    protected function handleHttpNotFoundException(): HttpJsonResponse|AnonymousResourceCollection
    {
        return JsonResponse::notFound('Route not found');
    }

    protected function handleHttpResponseException($request, HttpResponseException $exception)
    {
        $message    = $exception->getResponse()->getData()->message;
        $statusCode = $exception->getResponse()->getStatusCode();

        if ($request->is('api/*/v3/*')) {
            return resolve(ResponseBuilder::class)->failed($message, $statusCode);
        }

        return JsonResponse::json($message, $statusCode);
    }

    protected function handleGenericException($request, Throwable $exception, array $debugInfo)
    {
        $defaultMessage = sprintf(
            config('app.default_message_error', '%s'),
            Response::$statusTexts[Response::HTTP_INTERNAL_SERVER_ERROR]
        );

        if ($request->is('api/*/v3/*')) {
            return resolve(ResponseBuilder::class)->failed($defaultMessage);
        }

        return JsonResponse::error($defaultMessage, $debugInfo);
    }
}
