<?php

namespace Modules\LMS\Exceptions\Business;

class ProductApplicationException
{
    public static function couldNotAddProduct(): self
    {
        return new self();
    }

    public static function couldNotFindProduct(): self
    {
        return new self();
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
}
