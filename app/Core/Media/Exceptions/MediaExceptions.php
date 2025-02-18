<?php

namespace App\Core\Media\Exceptions;

use App\Exceptions\HttpStatusCodeEnum;
use App\Exceptions\TechnicalException;

class MediaExceptions extends TechnicalException
{
    private const MODULE_ACCESS_DENIED = 'شما به این ماژول دسترسی ندارید.';
    private const ENTITY_NOT_FOUND = 'رکورد مورد نظر یافت نشد.';
    private const SOURCE_MODEL_NOT_FOUND = 'رکورد مقصد مورد نظر یافت نشد.';

    protected function statusCode(): HttpStatusCodeEnum
    {
        return HttpStatusCodeEnum::HTTP_FORBIDDEN;
    }

    public static function moduleAccessDenied(): self
    {
        return new self(self::MODULE_ACCESS_DENIED);
    }

    public static function entityNotFound(): self
    {
        return new self(self::ENTITY_NOT_FOUND);
    }

    public static function sourceModelNotFound(): self
    {
        return new self(self::SOURCE_MODEL_NOT_FOUND);
    }
}
