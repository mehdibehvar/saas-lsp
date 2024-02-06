<?php

namespace App\Core\Brand\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class BrandApplicationException extends BusinessException
{
    private const BRAND_NOT_FOUND = 'برند پیدا نشد';

    public static function brandNotFound(): self
    {
        return new self(self::BRAND_NOT_FOUND);
    }
}
