<?php

namespace App\Core\General\Utilities;

use Symfony\Component\HttpFoundation\Response;

class ResponseFactory
{
    public static function json(string $msg, int $status = Response::HTTP_OK, array $data = [])
    {
        return response()->json([
            'success' => $status == 200,
            'message' => $msg,
            'data' => $data
        ], $status);
    }

    public static function theme()
    {

    }
}
