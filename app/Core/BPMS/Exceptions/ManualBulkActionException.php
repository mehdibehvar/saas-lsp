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

namespace App\Core\BPMS\Exceptions;

use App\Exceptions\BaseException;

class ManualBulkActionException extends BaseException
{
    public const INVALID_STRATEGY = 'اقدام ارسال شده نامعتبر است.';

    public const INVALID_DATA = 'اطلاعات وارد شده نامعتبر است.';

    public static function invalidData(array $errors): self
    {
        return new self(self::INVALID_DATA, 422, $errors);
    }

    public static function invalidStrategy(): self
    {
        return new self(self::INVALID_STRATEGY, 422);
    }
}
