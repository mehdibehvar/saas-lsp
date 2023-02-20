<?php

namespace App\Modules\Gamification\Shared\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class GamificationExceptions extends TechnicalException
{
    public const INVALIDPROPERTIES = 'پارامتر های ارسالی نامعتبر می باشد.';

    public static function invalidProperties()
    {
        return new self(self::INVALIDPROPERTIES);
    }
}
