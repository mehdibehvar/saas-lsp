<?php

namespace App\Modules\LMS\Product\Exceptions\Business;


use App\Exceptions\BusinessException;

class ProductItemApplicationException extends BusinessException
{
    public static function couldNotFindProductItem(): self
    {
        return new self(__('product::errors.could_not_find_product_item'));
    }

    public static function couldNotPublishProductItem(): self
    {
        return new self(__('product::errors.could_not_publish_product_item'));
    }

    public static function itemDoesNotHaveVideo(): self
    {
        return new self(__('product::errors.item_does_not_have_video'));
    }

    public static function duplicateVideo(): self
    {
        return new self(__('product::errors.duplicate_video'));
    }

    public static function canNotPublishChapterWithNoPublishedItems(): self
    {
        return new self(__('product::errors.can_not_publish_chapter_with_no_published_items'));
    }

    public static function streamingFileAttachmentNotCreated(): self
    {
        return new self(__('product::errors.streaming_file_attachment_not_created'));
    }

    public static function canNotPublishQuizWithNoQuestion(): self
    {
        return new self(__('product::errors.can_not_publish_quiz_with_no_question'));
    }

    public static function canNotDeletePublishedItem(): self
    {
        return new self(__('product::errors.can_not_delete_published_item'));
    }
}
