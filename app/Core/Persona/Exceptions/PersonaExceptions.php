<?php

namespace App\Core\Persona\Exceptions;

use App\Core\General\Contracts\Exceptions\TechnicalException;

class PersonaExceptions extends TechnicalException
{
    public const INVALID_ARGUMENT = 'فرمت پاسخ های پرسونا معتبر نمی باشد.';

    public static function invalidArgument()
    {
        return new self(self::INVALID_ARGUMENT);
    }
}
