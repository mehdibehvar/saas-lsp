<?php

namespace App\Exceptions;

class SortOrderException extends BusinessException
{
    public const ADJUSTMENT_FAILED = 'تغییر ترتیب آیتم‌ها با مشکل مواجه شد.';


    public static function sortOrderError(): self
    {
        return new self(self::ADJUSTMENT_FAILED);
    }

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_INTERNAL_SERVER_ERROR;
    }
}
