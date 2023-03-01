<?php

namespace App\Http\Responses;

use Exception;

class Responses
{
    public static function failed($message, Exception $e = null, $status = 422)
    {
        if ($e) {
            logger()->error($e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

        return response()->json([
                                   'success' => false,
                                   'message' => $message,
                               ], $status);
    }

    public static function succeed($message, array $data = [])
    {
        return response()->json([
                                   'success' => true,
                                   'message' => $message,
                                   'data' => $data,
                               ]);
    }
}