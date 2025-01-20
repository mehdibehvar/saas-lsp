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

namespace App\Core\Notify\Exceptions;

use App\Exceptions\TechnicalException;

class ConfigBulkStoreException extends TechnicalException
{
    private const ERROR_MESSAGE = 'در هنگام ذخیره سازی اطلاعات مشکلی رخ داد، لطفا مجددا تلاش کنید.';

    public static function processFailed(): self
    {
        return new self(self::ERROR_MESSAGE);
    }
}
