<?php

namespace App\Exceptions;

use App\Helpers\ResponseBuilder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Models\BaseModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\HttpResponseException;
use Sentry\Laravel\Integration;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Illuminate\Http\Response as HttpResponse;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if (app()->runningInConsole()) {
                Integration::captureUnhandledException($e);
            } else {
                dispatch(function () use ($e) {
                    Integration::captureUnhandledException($e);
                })->afterResponse();
            }
        });
    }

    public function render($request, Throwable $e)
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
                    return $resp->failed($e->firstError(),$e->getSatusCode());
                }
                $resp = new JsonResponse;
                $resp->setStatus($e->getSatusCode());
                return $resp->setError($e->firstError());
            }

            return back()->withErrors($e->getErrors());
        }

        if ($request->is('api/*')) {
            $resp = resolve(ResponseBuilder::class);
            $resp->setResult((config('app.debug') ? [$e->getMessage(), $e->getTrace()] : []));

            if ($e instanceof ModelNotFoundException) {
                if ($request->is('api/*/v3/*')) {
                    return $resp->notFound('آیتم مورد نظر یافت نشد!');
                }

                return JsonResponse::notFound('آیتم مورد نظر یافت نشد!');
            } elseif ($e instanceof HttpResponseException) {
                if ($request->is('api/*/v3/*')) {
                    return $resp->failed(
                        $e->getResponse()->getData()->message,
                        $e->getResponse()->getStatusCode()
                    );
                }

                return JsonResponse::json($e->getResponse()->getData()->message, $e->getResponse()->getStatusCode());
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
                (config('app.debug') ? [$e->getMessage(), $e->getTrace()] : []),
            );
        }

        return parent::render($request, $e);
    }
}
