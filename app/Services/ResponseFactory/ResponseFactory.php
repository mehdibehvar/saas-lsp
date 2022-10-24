<?php

namespace App\Services\ResponseFactory;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResponseFactory
{
    public function json(Response $status, string $msg = '', array $data = [], array $headers = []): JsonResponse
    {
        return response()->json(
            ['data' => $data, 'msg' => $msg],
            $status,
            $headers,
        );
    }

    public static function theme(string $path, $data = []): View|\Illuminate\Contracts\View\Factory
    {
        return view($path, $data);
    }
}
