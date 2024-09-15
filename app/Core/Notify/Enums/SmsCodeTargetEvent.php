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

namespace App\Core\Notify\Enums;

enum SmsCodeTargetEvent: string
{
    case CreateTask         = 'create_task';
    case EnrollOnLmsProduct = 'enroll_on_lms_product';

    public function toPersian(): string
    {
        return match ($this) {
            self::CreateTask         => 'ایجاد تسک CRM',
            self::EnrollOnLmsProduct => 'ثبت نام در دوره آموزشی',
        };
    }
}
