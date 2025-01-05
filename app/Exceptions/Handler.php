<?php

declare (strict_types=1);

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
use App\Core\Media\Exceptions\MediaExceptions;
use App\Core\Media\Exceptions\MediaSecurityExceptions;
use App\Helpers\ResponseBuilder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response as ResponseAlias;
use Illuminate\Validation\ValidationException;
use Sentry\Laravel\Integration;
use Sentry\State\Scope;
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
        ThrottleRequestsException::class,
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
        $this->reportable(function (Throwable $exception): void {
            if (app()->runningInConsole()) {
                app('sentry')->configureScope(
                    function (Scope $scope){
                        $scope->setTag('execution_mode', 'cli');
                    }
                );
                Integration::captureUnhandledException($exception);
            } else {
                dispatch(function () use ($exception): void {
                    app('sentry')->configureScope(
                        function (Scope $scope){
                            $scope->setTag('execution_mode', 'http');
                        }
                    );
                    Integration::captureUnhandledException($exception);
                })->afterResponse();
            }
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e): ResponseAlias | HttpJsonResponse | AnonymousResourceCollection | RedirectResponse | Response
    {
        $debugInfo = config('app.debug') ? [$e->getMessage(), $e->getTrace()] : [];

        return match (true) {
            $e instanceof LSPInvalidData => $this->handleLSPInvalidDataException($request, $e),
            $e instanceof ValidateException => $this->handleValidateException($request, $e),
            $e instanceof ValidationException => $this->handleValidationException($request, $e),
            $e instanceof ThrottleRequestsException => $this->handleThrottleException($request, $e),
            $e instanceof MediaExceptions
            || $e instanceof MediaSecurityExceptions => $this->handleMediaException($request, $e),
            $e instanceof NotFoundHttpException
            && $request->is('api/*') => $this->handleHttpNotFoundException(),
            $e instanceof ModelNotFoundException
            && $request->is('api/*') => $this->handleModelNotFoundException($request),
            $e instanceof HttpResponseException
            && $request->is('api/*') => $this->handleHttpResponseException($request, $e),
            default => $this->handleGenericException($request, $e, $debugInfo)
        };
    }

    protected function handleLSPInvalidDataException(
        Request $request,
        LSPInvalidData $exception
    ): HttpJsonResponse | AnonymousResourceCollection | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return back()->withErrors($exception->getMessage());
    }

    protected function handleValidateException(
        Request $request,
        ValidateException $exception
    ): HttpJsonResponse | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            $response = $this->isApiV3($request) ? resolve(ResponseBuilder::class) : new JsonResponse();
            $response->setStatus($exception->getStatusCode());

            return $response->setError($exception->firstError());
        }

        return back()->withErrors($exception->getErrors());
    }

    protected function handleValidationException(
        Request $request,
        ValidationException $exception
    ): HttpJsonResponse | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            $response = $this->isApiV3($request) ? resolve(ResponseBuilder::class) : new JsonResponse();

            return $response->unprocessableEntity($exception->getMessage());
        }

        return back()->withErrors($exception->getMessage());
    }

    protected function handleMediaException(
        Request $request,
        MediaExceptions | MediaSecurityExceptions $exception
    ): HttpJsonResponse | RedirectResponse {

        if ($request->ajax() || $request->is('api/*')) {
            $response = resolve(ResponseBuilder::class);
            return $response->failed($exception->getMessage(), $exception->getCode());
        }

        return back()->withErrors($exception->getMessage());
    }

    protected function handleModelNotFoundException(Request $request): HttpJsonResponse
    {
        $message = 'آیتم مورد نظر یافت نشد!';
        if ($this->isApiV3($request)) {
            return resolve(ResponseBuilder::class)->notFound($message);
        }

        return JsonResponse::notFound($message);
    }

    protected function handleHttpNotFoundException(): HttpJsonResponse | AnonymousResourceCollection
    {
        return JsonResponse::notFound('Route not found');
    }

    protected function handleHttpResponseException(
        Request $request,
        HttpResponseException $exception
    ): HttpJsonResponse {
        $message    = $exception->getResponse()->getData()->message;
        $statusCode = $exception->getResponse()->getStatusCode();

        if ($this->isApiV3($request)) {
            return resolve(ResponseBuilder::class)->failed($message, $statusCode);
        }

        return JsonResponse::json($message, $statusCode);
    }

    protected function handleGenericException(
        Request $request,
        Throwable $exception,
        array $debugInfo
    ) {
        if (app()->runningInConsole()) {
            Integration::captureUnhandledException($exception);
        } else {
            dispatch(function () use ($exception): void {
                Integration::captureUnhandledException($exception);
            })->afterResponse();
        }

        if ($request->ajax() || $request->is('api/*')) {
            $defaultMessage = sprintf(
                config('app.default_message_error', '%s'),
                Response::$statusTexts[Response::HTTP_INTERNAL_SERVER_ERROR]
            );

            if ($this->isApiV3($request)) {
                return resolve(ResponseBuilder::class)
                    ->setResult($debugInfo)
                    ->failed($defaultMessage);
            }
            return JsonResponse::error($defaultMessage, $debugInfo);
        }

        return parent::render($request, $exception);
    }

    private function handleThrottleException(
        Request $request,
        ThrottleRequestsException $exception
    ): HttpJsonResponse | RedirectResponse {
        if ($this->isApiV3($request)) {
            return resolve(ResponseBuilder::class)->failed(
                trans('errors.too_many_attempts'),
                $exception->getStatusCode()
            );
        }


        if ($request->ajax() || $request->is('api/*')) {
            return JsonResponse::json(
                trans('errors.too_many_attempts'),
                $exception->getStatusCode()
            );
        }

        return back()->withErrors(
            trans('errors.too_many_attempts')
        );
    }

    private function isApiV3(Request $request): bool
    {
        return $request->is('api/*/v3/*') || $request->is('api/v3/*');
    }
}
