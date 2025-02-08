<?php

declare(strict_types=1);

namespace App\Core\Term\Exceptions;

use App\Exceptions\BaseException;
use App\Exceptions\HttpStatusCodeEnum;

class MaxDepthExceededException extends BaseException
{
    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_CONFLICT;
    }
}
 