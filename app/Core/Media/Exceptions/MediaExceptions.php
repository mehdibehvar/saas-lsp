<?php

namespace App\Core\Media\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;
use Symfony\Component\HttpFoundation\Response;

class MediaExceptions extends TechnicalException
{
    private const MODULE_ACCESS_DENIED = 'شما به این ماژول دسترسی ندارید.';
    private const ENTITY_NOT_FOUND = 'رکورد مورد نظر یافت نشد.';
    private const SOURCE_MODEL_NOT_FOUND = 'رکورد مقصد مورد نظر یافت نشد.';

    public static function moduleAccessDenied()
    {
        return new self(self::MODULE_ACCESS_DENIED, Response::HTTP_FORBIDDEN);
    }

    public static function entityNotFound()
    {
        return new self(self::ENTITY_NOT_FOUND, Response::HTTP_FORBIDDEN);
    }

    public static function sourceModelNotFound()
    {
        return new self(self::SOURCE_MODEL_NOT_FOUND, Response::HTTP_FORBIDDEN);
    }
}
