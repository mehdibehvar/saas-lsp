<?php

namespace App\Core\Access\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class RoleApplicationException extends BusinessException
{
    public const ROLE_DOES_NOT_EXIST = 'نقش کاربر وجود ندارد';

    public static function roleDoesNotExist(): self
    {
        return new self(self::ROLE_DOES_NOT_EXIST);
    }
}
