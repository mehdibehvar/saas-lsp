<?php

namespace Modules\LMS\Exceptions\Business;

class ProductApplicationException extends \Exception
{
    private const COULD_ONT_FOUND_PRODUCT = 'محصول پیدا نشد';
    private const COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM = 'دوره آیتمی ندارد';
    private const THE_PRODUCT_SLUG_MUST_BE_UNIQUE = 'slug محصول باید یکتا باید';

    public static function couldNotAddProduct(): self
    {
        return new self();
    }

    public static function couldNotFindProduct(): self
    {
        return new self(self::COULD_ONT_FOUND_PRODUCT);
    }

    public static function theProductSlugMustBeUnique(): self
    {
        return new self(self::THE_PRODUCT_SLUG_MUST_BE_UNIQUE);
    }

    public static function couldNotFindProductItem(): self
    {
        return new self();
    }

    public static function couldNotFindUserItem(): self
    {
        return new self();
    }

    public static function couldNotPublishProductItem(): self
    {
        return new self();
    }

    public static function couldNotRemoveProduct(): self
    {
        return new self();
    }

    public static function couldNotScheduleProductItem(): self
    {
        return new self();
    }

    public static function duplicateVideo(): self
    {
        return new self();
    }

    public static function invalidUserItemState(): self
    {
        return new self();
    }

    public static function productItem(): self
    {
        return new self();
    }

    public static function couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem(): self
    {
        return new self(self::COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM);
    }
}
