<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection as ResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class JsonResponse
{
    public static function json(string $msg, int $status, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        if ($data instanceof ResourceCollection) {
            return $data->additional([
                'success' => ($status >= 200 and $status <= 299),
                'message' => $msg,
            ]);
        }
        return response()->json(
            ['success' => ($status >= 200 and $status <= 299), 'message' => $msg, 'data' => $data],
            $status,
            $headers,
        );
    }

    public static function successfullyCreated(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_CREATED, $data, $headers);
    }

    public static function success(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_OK, $data, $headers);
    }

    public static function forbidden(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_FORBIDDEN, $data, $headers);
    }

    public static function notFound(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_NOT_FOUND, $data, $headers);
    }

    public static function unprocessableEntity(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_UNPROCESSABLE_ENTITY, $data, $headers);
    }

    public static function badRequest(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_BAD_REQUEST, $data, $headers);
    }

    public static function notImplemented(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_NOT_IMPLEMENTED, $data, $headers);
    }

    public static function serviceUnavailable(string $msg, array|Collection|ResourceCollection|JsonResource $data = [], array $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_SERVICE_UNAVAILABLE, $data, $headers);
    }

    public static function error(string $msg, array $data = [], array|Collection|ResourceCollection|JsonResource $headers = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_INTERNAL_SERVER_ERROR, $data, $headers);
    }
}
