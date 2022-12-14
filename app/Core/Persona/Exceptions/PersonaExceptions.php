<?php

namespace App\Core\Persona\Exceptions;

use Core\Contracts\Exceptions\TechnicalException;

class PersonaExceptions extends TechnicalException
{
    public const InvalidArgument = 'فرمت پاسخ های پرسونا معتبر نمی باشد.';

    public static function invalidArgument()
    {
        return new self(self::InvalidArgument);
    }
}
