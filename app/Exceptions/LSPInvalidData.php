<?php

namespace App\Exceptions;

class LSPInvalidData extends BaseException
{
    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_UNPROCESSABLE_ENTITY;
    }
}
 