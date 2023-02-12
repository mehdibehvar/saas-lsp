<?php

namespace App\Core\Access\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PermissionApplicationException extends BusinessException
{
    public const PERMISSION_DOES_NOT_EXIST = 'دسترسی وجود ندارد';

    public static function permissionDoesNotExist(): self
    {
        return new self(self::PERMISSION_DOES_NOT_EXIST);
    }
}
