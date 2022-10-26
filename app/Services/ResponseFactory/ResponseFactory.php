<?php

namespace App\Services\ResponseFactory;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class ResponseFactory
{
    public function json(string $msg, int $status, array $data = [], array $headers = []): JsonResponse
    {
        return response()->json(
            ['success' => $status == 200, 'message' => $msg, 'data' => $data],
            $status,
            $headers,
        );
    }

    public static function theme(string $path, $data = []): View|\Illuminate\Contracts\View\Factory
    {
        return view($path, $data);
    }
}
