<?php

namespace App\Http\Controllers;

class ErrorController
{
    public function notFound()
    {
        return response()->json('Not Found', 404);
    }

    public function methodNotAllowed()
    {
        return response()->json('Not Allowed', 401);
    }
}
