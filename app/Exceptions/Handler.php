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
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Validation\ValidationException;
use Sentry\Laravel\Integration;
use Spatie\MediaLibrary\MediaCollections\Exceptions\DiskCannotBeAccessed;
use Symfony\Component\HttpFoundation\Response;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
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
        $this->reportable(static function (\Throwable $e): void {
            if (app()->runningInConsole()) {
                Integration::captureUnhandledException($e);
            } else {
                dispatch(static function () use ($e): void {
                    Integration::captureUnhandledException($e);
                })->afterResponse();
            }
        });
    }

    public function render($request, \Throwable $e)
    {
        if ($e instanceof LSPInvalidData) {
            if ($request->ajax() || $request->is('api/*')) {
                return JsonResponse::unprocessableEntity($e->getMessage());
            }

            return back()->withErrors($e->getMessage());
        }

        // Handle Entity Validator exceptions.
        if ($e instanceof ValidateException) {

            if ($request->ajax() || $request->is('api/*')) {
                if ($request->is('api/*/v3/*')) {
                    $resp = resolve(ResponseBuilder::class);

                    return $resp->failed($e->firstError(), HttpResponse::HTTP_UNPROCESSABLE_ENTITY);
                }
                $resp = new JsonResponse();
                $resp->setStatus($e->getSatusCode());

                return $resp->setError($e->firstError());
            }

            return back()->withErrors($e->getErrors());
        }

        if ($request->is('api/*')) {
            $resp = resolve(ResponseBuilder::class);

            if ($e instanceof DiskCannotBeAccessed) {
                return $resp->serviceUnavailable(
                    'کاربر گرامی، دسترسی به سرویس آپلود برای لحظاتی ممکن نمی باشد. لطفا دقایقی دیگر مجددا تلاش کنید.',
                    500
                );
            }

            $resp->setResult(config('app.debug') ? [$e->getMessage(), $e->getTrace()] : []);

            if ($e instanceof ModelNotFoundException) {
                if ($request->is('api/*/v3/*')) {
                    return $resp->notFound('آیتم مورد نظر یافت نشد!');
                }

                return JsonResponse::notFound('آیتم مورد نظر یافت نشد!');
            }
            if ($e instanceof HttpResponseException) {
                if ($request->is('api/*/v3/*')) {
                    return $resp->failed(
                        $e->getResponse()->getData()->message,
                        $e->getResponse()->getStatusCode()
                    );
                }

                return JsonResponse::json($e->getResponse()->getData()->message, $e->getResponse()->getStatusCode());
            }

            if ($e instanceof ValidationException) {
                if ($request->is('api/*/v3/*')) {
                    return $resp->failed(
                        $e->getMessage(),
                        $e->status
                    );
                }

                return JsonResponse::json($e->getMessage(), $e->status);
            }

            if ($request->is('api/*/v3/*')) {
                return $resp->failed(sprintf(
                    config('app.default_message_error', '%s'),
                    Response::$statusTexts[Response::HTTP_INTERNAL_SERVER_ERROR]
                ));
            }

            return JsonResponse::error(
                sprintf(
                    config('app.default_message_error', '%s'),
                    Response::$statusTexts[Response::HTTP_INTERNAL_SERVER_ERROR]
                ),
                config('app.debug') ? [$e->getMessage(), $e->getTrace()] : [],
            );
        }

        return parent::render($request, $e);
    }
}
