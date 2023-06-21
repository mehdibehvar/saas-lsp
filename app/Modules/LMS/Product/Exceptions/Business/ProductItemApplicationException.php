<?php

namespace App\Modules\LMS\Product\Exceptions\Business;


use App\Core\General\Contracts\Exceptions\BusinessException;

class ProductItemApplicationException extends BusinessException
{
    private const COULD_NOT_FIND_PRODUCT_ITEM = 'آیتم یافت نشد';
    private const COULD_NOT_PUBLISH_PRODUCT_ITEM = 'آیتم منتشر نشد';
    private const ITEM_DOES_NOT_HAVE_VIDEO = 'آیتم ویدیویی ندارد';
    private const DUPLICATE_VIDEO = 'ویدیو وجود دارد';

    public static function couldNotFindProductItem(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT_ITEM);
    }

    public static function couldNotPublishProductItem(): self
    {
        return new self(self::COULD_NOT_PUBLISH_PRODUCT_ITEM);
    }

    public static function itemDoesNotHaveVideo(): self
    {
        return new self(self::ITEM_DOES_NOT_HAVE_VIDEO);
    }

    public static function duplicateVideo(): self
    {
        return new self(self::DUPLICATE_VIDEO);
    }
}
