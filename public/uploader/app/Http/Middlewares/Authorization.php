<?php

namespace App\Http\Middlewares;

use App\Utilities\Jwt;

class Authorization
{
    public static function checkApiKey($token)
    {
        if (! $token) {
            return false;
        }

        $secret = \config('authorization.secret');
        if (! $secret) {
            return false;
        }

        return Jwt::verify($token, $secret);
    }
}