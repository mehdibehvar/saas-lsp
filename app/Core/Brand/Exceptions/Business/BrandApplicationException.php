<?php

namespace App\Core\Brand\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class BrandApplicationException extends BusinessException
{
    private const BRAND_NOT_FOUND = 'برند پیدا نشد';
    private const ONLY_ONE_BRAND_CAN_BE_MAIN = 'تنها یک برند میتواند برند اصلی باشد';
    private const BRAND_SLUG_EXISTS = 'برند با این اسلاگ وجود دارد';
    private const BRAND_WITH_SAME_ORDER_EXISTS = 'ترتیب قرار گیری تکراری است';

    public static function brandNotFound(): self
    {
        return new self(self::BRAND_NOT_FOUND);
    }

    public static function onlyOneBrandCanBeMain(): self
    {
        return new self(self::ONLY_ONE_BRAND_CAN_BE_MAIN);
    }

    public static function brandSlugExists(): self
    {
        return new self(self::BRAND_SLUG_EXISTS);
    }

    public static function brandWithSameOrderExists(): self
    {
        return new self(self::BRAND_WITH_SAME_ORDER_EXISTS);
    }
}
