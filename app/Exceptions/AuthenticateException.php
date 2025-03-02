<?php

namespace App\Exceptions;

class AuthenticateException extends BaseException
{
    public static function notLoggedIn(): self
    {
        return new self(
            trans('auth.not_logged_in')
        );
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_FORBIDDEN;
    }
}
