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

namespace App\Core\User\Enums;

use App\Core\General\Contracts\EnumHasPersianListTrait;

enum ResumeType: string
{
    use EnumHasPersianListTrait;

    case Teacher = 'teacher';
    case Mentor  = 'mentor';
    case User    = 'user';

    public function toPersian(): string
    {
        return match ($this) {
            self::Teacher => 'مدرس',
            self::Mentor  => 'منتور',
            self::User    => 'کاربر',
        };
    }
}
