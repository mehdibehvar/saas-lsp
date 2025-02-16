<?php

namespace App\Modules\LMS\Product\Exceptions\Business;


use App\Exceptions\BusinessException;

class ProductItemApplicationException extends BusinessException
{
    private const COULD_NOT_FIND_PRODUCT_ITEM = 'آیتم یافت نشد';
    private const COULD_NOT_PUBLISH_PRODUCT_ITEM = 'آیتم منتشر نشد';
    private const ITEM_DOES_NOT_HAVE_VIDEO = 'آیتم ویدیویی ندارد';
    private const DUPLICATE_VIDEO = 'ویدیو وجود دارد';
    private const CAN_NOT_PUBLISH_CHAPTER_WITH_NO_PUBLISHED_ITEMS = 'سرفصل باید جلسه منتشر شده داشته باشد';
    private const STREAMING_FILE_ATTACHMENT_NOT_CREATED = 'فایل در سرویس استریم ساخته نشد';
    private const CAN_NOT_PUBLISH_QUIZ_WITH_NO_QUESTION = 'برای این ایتم سوالاتی ایجاد نشده است';
    private const CAN_NOT_DELETE_PUBLISHED_ITEM = 'جلسه منتشر شده قابل حذف نیست.';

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

    public static function canNotPublishChapterWithNoPublishedItems(): self
    {
        return new self(self::CAN_NOT_PUBLISH_CHAPTER_WITH_NO_PUBLISHED_ITEMS);
    }

    public static function streamingFileAttachmentNotCreated(): self
    {
        return new self(self::STREAMING_FILE_ATTACHMENT_NOT_CREATED);
    }

    public static function canNotPublishQuizWithNoQuestion(): self
    {
        return new self(self::CAN_NOT_PUBLISH_QUIZ_WITH_NO_QUESTION);
    }

    public static function canNotDeletePublishedItem(): self
    {
        return new self(self::CAN_NOT_DELETE_PUBLISHED_ITEM);
    }
}
