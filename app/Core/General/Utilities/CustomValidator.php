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

namespace App\Core\General\Utilities;

class CustomValidator
{
    public static function isMobileValid(string $mobile): bool
    {
        return (bool) preg_match('/^(\\+98|0)?9\\d{9}$/', $mobile);
    }

    public static function isFullNameValid(string $fullName): bool
    {
        return str_contains(trim($fullName), ' ') && mb_strlen($fullName) > 6;
    }

    public static function isEmailValid(?string $email): bool
    {
        if (null === $email) {
            return false;
        }

        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function isJalaliDateValid(string $date): bool
    {
        $pattern = '/^(13|14)\d{2}\/(0[1-9]|1[0-2])\/(0[1-9]|[12]\d|3[01])$/';

        return (bool) preg_match($pattern, $date);
    }
}
