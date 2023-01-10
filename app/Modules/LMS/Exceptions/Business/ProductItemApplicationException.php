<?php

namespace Modules\LMS\Exceptions\Business;

class ProductItemApplicationException extends \Exception
{
    private const COULD_NOT_FIND_PRODUCT_ITEM = 'آیتم یافت نشد';
    private const COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM = 'دوره آیتمی ندارد';

    public static function couldNotFindProductItem(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT_ITEM);
    }

    public static function couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem(): self
    {
        return new self(self::COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM);
    }
}
