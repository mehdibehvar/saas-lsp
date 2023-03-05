<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Symfony\Component\HttpFoundation\Response;

class JsonResponse
{
    public static function json(string $msg, int $status, array $data = [], array $headers = []): HttpJsonResponse
    {
        return response()->json(
            ['success' => ($status >= 200 and $status <= 299), 'message' => $msg, 'data' => $data],
            $status,
            $headers,
        );
    }

    public static function successfullyCreated(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_CREATED, $data, $headers);
    }

    public static function success(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_OK, $data, $headers);
    }

    public static function forbidden(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_FORBIDDEN, $data, $headers);
    }

    public static function notFound(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_NOT_FOUND, $data, $headers);
    }

    public static function unprocessableEntity(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_UNPROCESSABLE_ENTITY, $data, $headers);
    }

    public static function badRequest(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_BAD_REQUEST, $data, $headers);
    }

    public static function notImplemented(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_NOT_IMPLEMENTED, $data, $headers);
    }

    public static function serviceUnavailable(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_SERVICE_UNAVAILABLE, $data, $headers);
    }

    public static function error(string $msg, array $data = [], array $headers = []): HttpJsonResponse
    {
        return self::json($msg, Response::HTTP_INTERNAL_SERVER_ERROR, $data, $headers);
    }
}
