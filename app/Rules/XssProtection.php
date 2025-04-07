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

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class XssProtection implements Rule
{
    public function passes($attribute, $value): bool
    {
        $sanitized = html_anti_xss($value);

        return $sanitized === $value;
    }

    public function message(): string
    {
        return 'استفاده از کاراکترهای خاص یا کدهای زبان‌های برنامه‌نویسی، به عنوان :attribute، ممنوع است. کاراکترهای خاص یا کدهای زبان‌های برنامه‌نویسی را حذف کنید.';
    }
}
