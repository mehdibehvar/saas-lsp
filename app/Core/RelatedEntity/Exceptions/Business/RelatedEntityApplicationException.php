<?php

namespace App\Core\RelatedEntity\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class RelatedEntityApplicationException extends BusinessException
{
    private const ENTITY_TYPE_DOES_NOT_EXISTS = 'entity type does not exists';

    public static function entityTypeDoesNotExists(): self
    {
        return new self(self::ENTITY_TYPE_DOES_NOT_EXISTS);
    }
}
