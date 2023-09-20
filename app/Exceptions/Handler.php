<?php

namespace App\Exceptions;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Core\Http\Responses\ApiResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Sentry\Laravel\Integration;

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
            Integration::captureUnhandledException($e);
        });
    }

    public function render($request, Throwable $e)
    {
        // Handle Entity Validator exceptions.
        if ($e instanceof ValidateException) {
            if ($request->ajax()) {
                return response()->json([
                                            'message' => $e->getErrors(),
                                            'status' => 422,
                                        ], 422);
            }

            return back()->withErrors($e->getErrors());
        }

        if ($e instanceof ModelNotFoundException) {
            $routePrefix = $request->route()->getPrefix();
            if ($routePrefix && str_contains($routePrefix, 'api')) {
                return JsonResponse::notFound('آیتم مورد نظر یافت نشد!');
            }
        }

        return parent::render($request, $e);
    }
}
