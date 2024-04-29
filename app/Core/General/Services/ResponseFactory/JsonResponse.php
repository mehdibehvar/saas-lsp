<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Http\JsonResponse as HttpJsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection as ResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use phpDocumentor\Reflection\Types\Nullable;
use Symfony\Component\HttpFoundation\Response;

class JsonResponse
{
    protected int $status;

    public static function json(string $msg, int $status, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        if ($data instanceof ResourceCollection) {
            $additional = array_merge($data->additional, [
                'success' => ($status >= 200 and $status <= 299),
                'message' => $msg,
            ]);
            return $data->additional($additional);
        }
        return response()->json(
            [
                'success' => ($status >= 200 and $status <= 299),
                'message' => $msg,
                'data' => $data
            ],
            $status,
        );
    }

    public static function successfullyCreated(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_CREATED, $data);
    }

    public static function success(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_OK, $data);
    }

    public static function forbidden(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_FORBIDDEN, $data);
    }

    public static function notFound(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_NOT_FOUND, $data);
    }

    public static function unprocessableEntity(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_UNPROCESSABLE_ENTITY, $data);
    }

    public static function badRequest(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_BAD_REQUEST, $data);
    }

    public static function notImplemented(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_NOT_IMPLEMENTED, $data);
    }

    public static function serviceUnavailable(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_SERVICE_UNAVAILABLE, $data);
    }

    public static function error(string $msg, array|Collection|ResourceCollection|JsonResource $data = []): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, Response::HTTP_INTERNAL_SERVER_ERROR, $data);
    }

    public  function setStatus(int $status): int
    {
        return   $this->status = $status;
    }

    public function  setError(string $msg): HttpJsonResponse|ResourceCollection
    {
        return self::json($msg, $this->status);
    }
}
