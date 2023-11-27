<?php

namespace App\Modules\LMS\Product\Exceptions\Business;


use App\Core\General\Contracts\Exceptions\BusinessException;

class ProductApplicationException extends BusinessException
{
    private const COULD_NOT_ADD_PRODUCT = '';
    private const COULD_NOT_FIND_PRODUCT = 'محصول پیدا نشد';
    private const THE_PRODUCT_SLUG_MUST_BE_UNIQUE = 'slug محصول باید یکتا باید';
    private const COULD_NOT_DELETE_PRODUCT_BECAUSE_OF_ACTIVE_SHARE = 'این محصول به دلیل داشتن اشتراک های فعال، قابل حذف نمی باشد';
    private const COULD_NOT_FIND_PRODUCT_ITEM = '';
    private const COULD_NOT_FIND_USER_ITEM = '';
    private const COULD_NOT_PUBLISH_PRODUCT_ITEM = '';
    private const COULD_NOT_REMOVE_PRODUCT = '';
    private const COULD_NOT_SCHEDULE_PRODUCT_ITEM = '';
    private const DUPLICATE_VIDEO = '';
    private const INVALID_USER_ITEM_STATE = '';
    private const COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM = 'دوره آیتمی ندارد';
    private const TEACHER_ALREADY_EXISTS = 'مدرس از قبل در دوره ثبت شده است';
    public const MENTOR_ALREADY_EXISTS = 'منتور از قبل در دوره دارد';
    private const MENTOR_DOES_NOT_EXISTS = 'منتور در این دوره وجود ندارد';
    private const PRODUCT_MUST_HAVE_STREAM_ID_AND_SERVICE = 'محصول باید stream id و stream service داشته باشد';

    public static function couldNotAddProduct(): self
    {
        return new self(self::COULD_NOT_ADD_PRODUCT);
    }

    public static function couldNotFindProduct(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT);
    }

    public static function theProductSlugMustBeUnique(): self
    {
        return new self(self::THE_PRODUCT_SLUG_MUST_BE_UNIQUE);
    }

    public static function couldNotDeleteProductBecauseOfActiveShare(): self
    {
        return new self(self::COULD_NOT_DELETE_PRODUCT_BECAUSE_OF_ACTIVE_SHARE);
    }

    public static function couldNotFindProductItem(): self
    {
        return new self(self::COULD_NOT_FIND_PRODUCT_ITEM);
    }

    public static function couldNotFindUserItem(): self
    {
        return new self(self::COULD_NOT_FIND_USER_ITEM);
    }

    public static function couldNotPublishProductItem(): self
    {
        return new self(self::COULD_NOT_PUBLISH_PRODUCT_ITEM);
    }

    public static function couldNotRemoveProduct(): self
    {
        return new self(self::COULD_NOT_REMOVE_PRODUCT);
    }

    public static function couldNotScheduleProductItem(): self
    {
        return new self(self::COULD_NOT_SCHEDULE_PRODUCT_ITEM);
    }

    public static function duplicateVideo(): self
    {
        return new self(self::DUPLICATE_VIDEO);
    }

    public static function invalidUserItemState(): self
    {
        return new self(self::INVALID_USER_ITEM_STATE);
    }

    public static function couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem(): self
    {
        return new self(self::COULD_NOT_ACCESS_PRODUCT_ITEM_CAUSE_OF_PRODUCT_DOES_NOT_HAVE_ANY_ITEM);
    }

    public static function teacherAlreadyExists(): self
    {
        return new self(self::TEACHER_ALREADY_EXISTS);
    }

    public static function mentorAlreadyExists(): self
    {
        return new self(self::MENTOR_ALREADY_EXISTS);
    }

    public static function mentorDoesNotExists(): self
    {
        return new self(self::MENTOR_DOES_NOT_EXISTS);
    }

    public static function productMustHaveStreamIdAndService(): self
    {
        return new self(self::PRODUCT_MUST_HAVE_STREAM_ID_AND_SERVICE);
    }
}
