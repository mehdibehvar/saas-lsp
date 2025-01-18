<?php

namespace App\Exceptions;


class AdminAccessDeniedException extends BaseException
{
    const MESSAGE = 'Unable to proceed: Missing required admin permissions.';

    public function __construct()
    {
        parent::__construct(
            message: self::MESSAGE,
        );
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_FORBIDDEN;
    }
}
