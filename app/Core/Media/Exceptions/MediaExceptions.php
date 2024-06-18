<?php

namespace App\Core\Media\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;
use Symfony\Component\HttpFoundation\Response;

class MediaExceptions extends TechnicalException
{
    private const MODULE_ACCESS_DENIED = 'شما به این ماژول دسترسی ندارید.';
    private const ENTITY_NOT_FOUND = 'رکورد مورد نظر یافت نشد.';

    public static function moduleAccessDeined()
    {
        return new self(self::MODULE_ACCESS_DENIED, Response::HTTP_FORBIDDEN);
    }

    public static function entityNotFound()
    {
        return new self(self::ENTITY_NOT_FOUND, Response::HTTP_FORBIDDEN);
    }
}
