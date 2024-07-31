<?php

declare (strict_types = 1);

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
use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response as ResponseAlias;
use Illuminate\Validation\ValidationException;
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
        $this->reportable(function (Throwable $exception): void {
            if (app()->runningInConsole()) {
                Integration::captureUnhandledException($exception);
            } else {
                dispatch(function () use ($exception): void {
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
    public function render($request, Throwable $e): ResponseAlias | HttpJsonResponse | AnonymousResourceCollection | RedirectResponse | Response
    {
        $debugInfo = config('app.debug') ? [$e->getMessage(), $e->getTrace()] : [];

        return match (true) {
            $e instanceof LSPInvalidData => $this->handleLSPInvalidDataException($request, $e),
            $e instanceof ValidateException => $this->handleValidateException($request, $e),
            $e instanceof ValidationException => $this->handleValidationException($request, $e),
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

    /**
     * Handle LSPInvalidData exceptions.
     *
     * @param Request $request
     * @param LSPInvalidData $exception
     * @return HttpJsonResponse|AnonymousResourceCollection|RedirectResponse
     */
    protected function handleLSPInvalidDataException(Request $request, LSPInvalidData $exception):
    HttpJsonResponse | AnonymousResourceCollection | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return back()->withErrors($exception->getMessage());
    }

    /**
     * Handle Validate exceptions.
     *
     * @param Request $request
     * @param ValidateException $exception
     * @return HttpJsonResponse|RedirectResponse
     */
    protected function handleValidateException(Request $request, ValidateException $exception):
    HttpJsonResponse | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            $response = $request->is('api/*/v3/*') ? resolve(ResponseBuilder::class) : new JsonResponse();
            $response->setStatus($exception->getStatusCode());

            return $response->setError($exception->firstError());
        }

        return back()->withErrors($exception->getErrors());
    }

    /**
     * Handle Validation exceptions.
     *
     * @param Request $request
     * @param ValidationException $exception
     * @return HttpJsonResponse|RedirectResponse
     */
    protected function handleValidationException(Request $request, ValidationException $exception):
    HttpJsonResponse | RedirectResponse {
        if ($request->ajax() || $request->is('api/*')) {
            $response = $request->is('api/*/v3/*') ? resolve(ResponseBuilder::class) : new JsonResponse();

            return $response->unprocessableEntity($exception->getMessage());
        }

        return back()->withErrors($exception->getMessage());
    }

    /**
     * Handle Media exceptions.
     *
     * @param Request $request
     * @param MediaExceptions $exception
     * @return HttpJsonResponse|RedirectResponse
     */
    protected function handleMediaException(Request $request, MediaExceptions | MediaSecurityExceptions $exception):
    HttpJsonResponse | RedirectResponse {

        if ($request->ajax() || $request->is('api/*')) {
            $response = resolve(ResponseBuilder::class);
            return $response->failed($exception->getMessage(), $exception->getCode());
        }

        return back()->withErrors($exception->getMessage());
    }

    /**
     * Handle ModelNotFound exceptions.
     *
     * @param Request $request
     * @return HttpJsonResponse
     */
    protected function handleModelNotFoundException(Request $request): HttpJsonResponse
    {
        $message = 'آیتم مورد نظر یافت نشد!';
        if ($request->is('api/*/v3/*')) {
            return resolve(ResponseBuilder::class)->notFound($message);
        }

        return JsonResponse::notFound($message);
    }

    /**
     * Handle NotFoundHttp exceptions.
     *
     * @return HttpJsonResponse|AnonymousResourceCollection
     */
    protected function handleHttpNotFoundException(): HttpJsonResponse | AnonymousResourceCollection
    {
        return JsonResponse::notFound('Route not found');
    }

    /**
     * Handle HttpResponse exceptions.
     *
     * @param Request $request
     * @param HttpResponseException $exception
     * @return HttpJsonResponse
     */
    protected function handleHttpResponseException(Request $request, HttpResponseException $exception): HttpJsonResponse
    {
        $message    = $exception->getResponse()->getData()->message;
        $statusCode = $exception->getResponse()->getStatusCode();

        if ($request->is('api/*/v3/*')) {
            return resolve(ResponseBuilder::class)->failed($message, $statusCode);
        }

        return JsonResponse::json($message, $statusCode);
    }

    /**
     * Handle generic exceptions.
     *
     * @param Request $request
     * @param Throwable $exception
     * @param array $debugInfo
     * @return HttpJsonResponse|AnonymousResourceCollection|ResponseAlias|Response
     * @throws Throwable
     */
    protected function handleGenericException(Request $request, Throwable $exception, array $debugInfo)
    {
        if ($request->ajax() || $request->is('api/*')) {
            if (app()->runningInConsole()) {
                Integration::captureUnhandledException($exception);
            } else {
                dispatch(function () use ($exception): void {
                    Integration::captureUnhandledException($exception);
                })->afterResponse();
            }

            $defaultMessage = sprintf(
                config('app.default_message_error', '%s'),
                Response::$statusTexts[Response::HTTP_INTERNAL_SERVER_ERROR]
            );

            if ($request->is('api/*/v3/*')) {
                return resolve(ResponseBuilder::class)->failed($defaultMessage);
            }
            return JsonResponse::error($defaultMessage, $debugInfo);
        }
        return parent::render($request, $exception);
    }
}
