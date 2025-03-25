<?php

namespace App\Modules\Marketing\BannerPosition\Exceptions;

use App\Exceptions\HttpStatusCodeEnum;
use App\Exceptions\TechnicalException;

class BannerSlidesException extends TechnicalException
{
    public const NOT_FOUND = 'Item reordering operation failed => :message';


    public static function notFound(): self
    {
        return new self(self::NOT_FOUND);
    }
    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_NOT_FOUND;
    }
}
