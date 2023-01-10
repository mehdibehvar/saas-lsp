<?php

namespace Modules\LMS\Exceptions\Business;

class ProductItemApplicationException extends \Exception
{
    private const COULD_NOT_FIND_PRODUCT_ITEM = 'آیتم یافت نشد';

    public static function couldNotFindProductItem(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT_ITEM);
    }
}
