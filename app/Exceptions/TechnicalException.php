<?php

namespace App\Exceptions;

class TechnicalException extends BaseException
{
    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_BAD_REQUEST;
    }
}
