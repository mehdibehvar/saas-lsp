<?php

namespace Modules\LMS\Exceptions\Business;

class ProductItemApplicationException extends \Exception
{
    private const COULD_NOT_FIND_PRODUCT_ITEM = 'آیتم یافت نشد';
    private const COULD_NOT_PUBLISH_PRODUCT_ITEM = 'آیتم منتشر نشد';

    public static function couldNotFindProductItem(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT_ITEM);
    }

    public static function couldNotPublishProductItem(): self
    {
        return new self(self::COULD_NOT_PUBLISH_PRODUCT_ITEM);
    }
}
