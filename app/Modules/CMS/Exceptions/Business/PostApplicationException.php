<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Exceptions\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;

class PostApplicationException extends BusinessException
{
    private const USER_IS_REQUIRED = 'کاربر اجباری است';

    public static function userIsRequired(): self
    {
        return new self(self::USER_IS_REQUIRED);
    }
}
