<?php

namespace App\Exceptions;

class BusinessException extends BaseException
{
    protected function statusCode(): HttpStatusCodeEnum
    {
        return  HttpStatusCodeEnum::HTTP_PRECONDITION_REQUIRED;
    }
}
